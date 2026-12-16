<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * @group Alunos
     *
     * Lista alunos no escopo do perfil: turma atribuída para professores, escola vinculada para a equipe escolar e rede para Gestão e Administração.
     *
     * @authenticated
     *
     * @queryParam per_page integer Número de itens por página. Example: 15
     * @response 200 {"data":[{"id":1,"name":"Ana Silva","class_id":1,"guardian_name":"Maria Silva","guardian_phone":"11999990000","status":"ativo"}],"links":{},"meta":{}}
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);
        $user = $request->user();
        $students = Student::with('schoolClass');

        if ($user->role === 'professor') {
            $students->whereIn('class_id', $request->user()->classes()->select('classes.id'));
            if ($user->school_id) {
                $students->whereHas(
                    'schoolClass',
                    fn ($classQuery) => $classQuery->where('school_id', $user->school_id),
                );
            }
        } elseif (! $user->hasGlobalSchoolAccess()) {
            $students->whereHas('schoolClass', fn ($classQuery) => $classQuery
                ->whereNotNull('school_id')
                ->where('school_id', $user->school_id));
        }

        return response()->json($students->paginate($validated['per_page'] ?? 15));
    }

    /**
     * @group Alunos
     *
     * Cria um aluno. Permitido para Secretaria e Administração.
     *
     * @authenticated
     *
     * @bodyParam name string required Nome do aluno. Example: Ana Silva
     * @bodyParam class_id integer required ID da turma. Example: 1
     * @bodyParam guardian_name string required Nome do responsável. Example: Maria Silva
     * @bodyParam guardian_phone string required Telefone do responsável. Example: 11999990000
     * @bodyParam status string required Estado do aluno (ativo ou inativo). Example: ativo
     * @response 201 {"id":1,"name":"Ana Silva","class_id":1,"guardian_name":"Maria Silva","guardian_phone":"11999990000","status":"ativo"}
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateStudent($request);
        $this->ensureClassInScope($request, (int) $validated['class_id']);
        $student = Student::create($validated);

        return response()->json($student->load('schoolClass'), 201);
    }

    /**
     * @group Alunos
     *
     * Exibe um aluno dentro do escopo de turma ou escola do perfil autenticado.
     *
     * @authenticated
     *
     * @urlParam student integer required ID do aluno. Example: 1
     * @response 200 {"id":1,"name":"Ana Silva","class_id":1,"guardian_name":"Maria Silva","guardian_phone":"11999990000","status":"ativo"}
     */
    public function show(Request $request, Student $student): JsonResponse
    {
        $this->ensureUserHasStudentScope($request, $student);

        return response()->json($student->load('schoolClass'));
    }

    /**
     * @group Alunos
     *
     * Atualiza os dados de um aluno. Permitido para Secretaria, Direção, Coordenação e Administração.
     *
     * @authenticated
     *
     * @urlParam student integer required ID do aluno. Example: 1
     * @bodyParam name string Nome do aluno. Example: Ana Silva
     * @bodyParam class_id integer ID da turma. Example: 1
     * @bodyParam guardian_name string Nome do responsável. Example: Maria Silva
     * @bodyParam guardian_phone string Telefone do responsável. Example: 11999990000
     * @bodyParam status string Estado do aluno. Example: ativo
     * @response 200 {"id":1,"name":"Ana Silva","class_id":1,"guardian_name":"Maria Silva","guardian_phone":"11999990000","status":"ativo"}
     */
    public function update(Request $request, Student $student): JsonResponse
    {
        $validated = $this->validateStudent($request, partial: true);
        $this->ensureUserHasStudentScope($request, $student);
        if (isset($validated['class_id'])) {
            $this->ensureClassInScope($request, (int) $validated['class_id']);
        }
        $student->update($validated);

        return response()->json($student->fresh()->load('schoolClass'));
    }

    /**
     * @group Alunos
     *
     * Exclui um aluno. Permitido para Secretaria e Administração; bloqueado quando há histórico, conversas ou contas vinculadas.
     *
     * @authenticated
     *
     * @urlParam student integer required ID do aluno. Example: 1
     * @response 204
     * @response 409 {"message":"O aluno possui dados ou acessos vinculados e não pode ser excluído."}
     */
    public function destroy(Request $request, Student $student): JsonResponse
    {
        $this->ensureUserHasStudentScope($request, $student);
        if ($student->hasDeletionDependencies()) {
            return response()->json([
                'message' => 'O aluno possui dados ou acessos vinculados e não pode ser excluído.',
            ], 409);
        }

        $student->delete();

        return response()->json(null, 204);
    }

    private function validateStudent(Request $request, bool $partial = false): array
    {
        $required = $partial ? 'sometimes' : 'required';

        return $request->validate([
            'name' => [$required, 'string', 'max:255'],
            'class_id' => [$required, 'integer', 'exists:classes,id'],
            'guardian_name' => [$required, 'string', 'max:255'],
            'guardian_phone' => [$required, 'string', 'max:255'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'status' => [$required, Rule::in(['ativo', 'inativo'])],
        ]);
    }

    private function ensureUserHasStudentScope(Request $request, Student $student): void
    {
        $user = $request->user();
        if ($user->role === 'professor') {
            abort_unless($user->classes()->whereKey($student->class_id)->exists(), 404);
            if ($user->school_id) {
                abort_unless($student->schoolClass()->where('school_id', $user->school_id)->exists(), 404);
            }
        } elseif (! $user->hasGlobalSchoolAccess()) {
            abort_unless(
                $user->school_id
                && $student->schoolClass()
                    ->whereNotNull('school_id')
                    ->where('school_id', $user->school_id)
                    ->exists(),
                404,
            );
        }
    }

    private function ensureClassInScope(Request $request, int $classId): void
    {
        if (
            ! $request->user()->hasGlobalSchoolAccess()
            && (! $request->user()->school_id
            || ! SchoolClass::query()
                ->whereKey($classId)
                ->where('school_id', $request->user()->school_id)
                ->exists())
        ) {
            abort(404);
        }
    }
}
