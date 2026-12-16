<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class AccountPasswordController extends Controller
{
    public function index(Request $request): View
    {
        $roleLabels = $this->roleLabels();
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(array_keys($roleLabels))],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
        $search = trim($validated['q'] ?? '');
        $accounts = User::query()
            ->where('role', '!=', 'responsavel')
            ->with([
                'school:id,name',
                'studentProfile:id,user_id,name',
                'studentProfile.guardians:id,name',
            ])
            ->when($search !== '', fn ($query) => $query->where(
                fn ($matches) => $matches
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('studentProfile', fn ($profile) => $profile
                        ->where('guardian_name', 'like', "%{$search}%")
                        ->orWhere('guardian_email', 'like', "%{$search}%"))
                    ->orWhereHas('studentProfile.guardians', fn ($guardians) => $guardians
                        ->where('users.name', 'like', "%{$search}%")
                        ->orWhere('users.email', 'like', "%{$search}%")),
            ))
            ->when($validated['role'] ?? null, fn ($query, $role) => $query->where('role', $role))
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where(
                'is_active',
                $status === 'active',
            ))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.accounts.index', [
            'accounts' => $accounts,
            'roleLabels' => $roleLabels,
            'managedRoleLabels' => $this->managedRoleLabels(),
            'search' => $search,
            'selectedRole' => $validated['role'] ?? '',
            'selectedStatus' => $validated['status'] ?? '',
        ]);
    }

    public function create(): View
    {
        return view('admin.accounts.form', [
            'account' => new User,
            'roleLabels' => $this->managedRoleLabels(),
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'isSelf' => false,
        ]);
    }

    public function store(Request $request): Response
    {
        $validated = $this->validateAccount($request);
        $temporaryPassword = Str::random(32);
        $account = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'school_id' => $this->schoolForRole($validated['role'], $validated['school_id'] ?? null),
            'password' => $temporaryPassword,
            'must_change_password' => true,
            'is_active' => true,
        ]);

        Log::info('Administrator created an account.', [
            'administrator_id' => $request->user()->id,
            'account_id' => $account->id,
            'account_role' => $account->role,
        ]);

        return $this->temporaryPasswordResponse($account, $temporaryPassword);
    }

    public function edit(Request $request, User $account): View
    {
        abort_unless(array_key_exists($account->role, $this->managedRoleLabels()), 403);

        return view('admin.accounts.form', [
            'account' => $account,
            'roleLabels' => $this->managedRoleLabels(),
            'schools' => School::query()->orderBy('name')->get(['id', 'name']),
            'isSelf' => $account->is($request->user()),
        ]);
    }

    public function update(Request $request, User $account): RedirectResponse
    {
        abort_unless(array_key_exists($account->role, $this->managedRoleLabels()), 403);
        $validated = $this->validateAccount($request, $account);

        if ($account->is($request->user())) {
            $validated['role'] = $account->role;
            $validated['school_id'] = $account->school_id;
        }

        $account->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'school_id' => $this->schoolForRole($validated['role'], $validated['school_id'] ?? null),
        ]);

        return redirect()->route('admin.accounts.index')->with('status', 'Conta atualizada.');
    }

    public function updateStatus(Request $request, User $account): RedirectResponse
    {
        abort_if($account->is($request->user()), 403);
        $validated = $request->validate(['is_active' => ['required', 'boolean']]);
        $isActive = (bool) $validated['is_active'];

        if (! $isActive && $account->role === 'administrador' && $account->is_active
            && User::query()->where('role', 'administrador')->where('is_active', true)->count() <= 1) {
            throw ValidationException::withMessages([
                'is_active' => 'Não é possível desativar a última conta de administrador ativa.',
            ]);
        }

        DB::transaction(function () use ($account, $isActive): void {
            $account->is_active = $isActive;
            $account->save();

            if (! $isActive) {
                $this->revokeAccountAccess($account);
            }
        });

        Log::info('Administrator changed account status.', [
            'administrator_id' => $request->user()->id,
            'account_id' => $account->id,
            'is_active' => $isActive,
        ]);

        return redirect()->route('admin.accounts.index')->with(
            'status',
            $isActive ? 'Conta ativada.' : 'Conta desativada e acessos revogados.',
        );
    }

    public function reset(Request $request, User $account): Response
    {
        abort_if($account->is($request->user()), 403);

        $temporaryPassword = Str::random(32);

        DB::transaction(function () use ($account, $temporaryPassword): void {
            $account->forceFill([
                'password' => $temporaryPassword,
                'must_change_password' => true,
            ])->save();
            $this->revokeAccountAccess($account);
        });

        Log::info('Administrator issued temporary account credentials.', [
            'administrator_id' => $request->user()->id,
            'account_id' => $account->id,
            'account_role' => $account->role,
        ]);

        return $this->temporaryPasswordResponse($account, $temporaryPassword);
    }

    private function validateAccount(Request $request, ?User $account = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($account?->id),
            ],
            'role' => ['required', Rule::in(array_keys($this->managedRoleLabels()))],
            'school_id' => [
                Rule::requiredIf(! in_array($request->input('role'), ['gestao', 'administrador'], true)),
                'nullable',
                'integer',
                'exists:schools,id',
            ],
        ]);
    }

    private function schoolForRole(string $role, mixed $schoolId): ?int
    {
        return in_array($role, ['gestao', 'administrador'], true) ? null : (int) $schoolId;
    }

    private function revokeAccountAccess(User $account): void
    {
        $account->forceFill(['remember_token' => Str::random(60)])->save();
        $account->tokens()->delete();

        if (config('session.driver') !== 'database') {
            return;
        }

        $connection = config('session.connection');
        $table = config('session.table', 'sessions');

        if (! Schema::connection($connection)->hasTable($table)) {
            throw new RuntimeException('A tabela de sessões não existe; a alteração segura foi cancelada.');
        }

        DB::connection($connection)
            ->table($table)
            ->where('user_id', $account->id)
            ->delete();
    }

    private function temporaryPasswordResponse(User $account, string $temporaryPassword): Response
    {
        return response()
            ->view('admin.accounts.password-reset-result', compact('account', 'temporaryPassword'))
            ->header('Cache-Control', 'no-store, private')
            ->header('Pragma', 'no-cache');
    }

    private function roleLabels(): array
    {
        return $this->managedRoleLabels() + [
            'aluno' => 'Estudante',
        ];
    }

    private function managedRoleLabels(): array
    {
        return [
            'professor' => 'Professor',
            'coordenacao' => 'Coordenação',
            'direcao' => 'Direção',
            'secretaria' => 'Secretaria',
            'gestao' => 'Gestão',
            'administrador' => 'Administrador',
        ];
    }
}
