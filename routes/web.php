<?php

use App\Http\Controllers\Admin\AccountPasswordController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Coordinator\OpenAlertController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationReportController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\Secretary\StudentManagementController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\Teacher\ClassAttendanceController;
use App\Http\Controllers\Teacher\ClassJournalController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/conta/senha', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/conta/senha', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/forum', [ForumController::class, 'index'])
        ->middleware('role:professor,coordenacao,direcao,gestao,administrador,aluno')
        ->name('forum.index');
    Route::post('/forum', [ForumController::class, 'store'])
        ->middleware('role:professor,coordenacao,direcao,gestao,administrador,aluno')
        ->name('forum.store');
    Route::post('/forum/{topic}/respostas', [ForumController::class, 'reply'])
        ->middleware('role:professor,coordenacao,direcao,gestao,administrador,aluno')
        ->name('forum.reply');
    Route::delete('/forum/{topic}', [ForumController::class, 'destroy'])
        ->middleware('role:professor,coordenacao,direcao,gestao,administrador,aluno')
        ->name('forum.destroy');
    Route::post('/forum/{topic}/bloqueio', [ForumController::class, 'toggleLock'])
        ->middleware('role:professor,coordenacao,direcao,gestao,administrador')
        ->name('forum.lock');

    Route::prefix('chat')->name('chat.')->middleware('role:professor,coordenacao,direcao,secretaria,gestao,administrador,responsavel')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::post('/conversas', [ChatController::class, 'store'])->name('conversations.store');
        Route::get('/conversas/{conversation}', [ChatController::class, 'show'])->name('conversations.show');
        Route::post('/conversas/{conversation}/mensagens', [ChatController::class, 'send'])->name('messages.store');
        Route::post('/horarios', [ChatController::class, 'saveSchedule'])
            ->middleware('role:professor,coordenacao,direcao,secretaria,gestao,administrador')
            ->name('schedules.store');
    });

    Route::get('/alunos/{student}/boletim', [StudentPortalController::class, 'reportCard'])
        ->whereNumber('student')
        ->middleware('role:professor,coordenacao,direcao,secretaria,gestao,administrador,responsavel,aluno')
        ->name('students.report-card');
    Route::get('/alunos/{student}/boletim/pdf', [StudentPortalController::class, 'downloadReportCard'])
        ->whereNumber('student')
        ->middleware('role:professor,coordenacao,direcao,secretaria,gestao,administrador,responsavel,aluno')
        ->name('students.report-card.pdf');
    Route::get('/portal/familia', [StudentPortalController::class, 'index'])
        ->middleware('role:responsavel,aluno')
        ->name('students.portal');
});

Route::middleware(['auth', 'role:professor'])
    ->prefix('diario')
    ->name('attendance.')
    ->group(function () {
        Route::get('/', [ClassAttendanceController::class, 'index'])->name('index');
        Route::post('/', [ClassAttendanceController::class, 'store'])->name('store');
        Route::get('/acompanhamento', [ClassJournalController::class, 'index'])->name('journal.index');
        Route::post('/conteudos', [ClassJournalController::class, 'storeContent'])->name('journal.contents.store');
        Route::post('/notas', [ClassJournalController::class, 'storeGrade'])->name('journal.grades.store');
        Route::post('/ocorrencias', [ClassJournalController::class, 'storeOccurrence'])->name('journal.occurrences.store');
    });

Route::middleware(['auth', 'role:coordenacao,administrador'])
    ->prefix('coordenacao')
    ->name('coordinator.')
    ->group(function () {
        Route::get('/alertas', [OpenAlertController::class, 'index'])->name('alerts.index');
        Route::post('/alertas/{alert}/acompanhamentos', [OpenAlertController::class, 'storeFollowup'])->name('alerts.followups.store');
        Route::post('/alertas/{alert}/notificar', [OpenAlertController::class, 'notifyGuardian'])->name('alerts.notify');
        Route::get('/alertas/{alert}/relatorio', [OpenAlertController::class, 'report'])->name('alerts.report');
    });

Route::middleware(['auth', 'role:professor,coordenacao,direcao,secretaria,gestao,administrador,responsavel,aluno'])
    ->prefix('comunicados')
    ->name('announcements.')
    ->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('index');
        Route::get('/{announcement}/engajamento', [AnnouncementController::class, 'engagement'])
            ->whereNumber('announcement')
            ->middleware('role:direcao,coordenacao,gestao,administrador')
            ->name('engagement');
        Route::post('/{announcement}/leitura', [AnnouncementController::class, 'confirmRead'])
            ->whereNumber('announcement')
            ->name('confirm-read');
    });

Route::middleware(['auth', 'role:professor,direcao,coordenacao,secretaria,administrador'])
    ->prefix('direcao/comunicados')
    ->name('announcements.')
    ->group(function () {
        Route::get('/criar', [AnnouncementController::class, 'create'])->name('create');
        Route::post('/', [AnnouncementController::class, 'store'])->name('store');
    });

Route::middleware(['auth', 'role:secretaria,direcao,coordenacao,administrador'])
    ->prefix('secretaria/alunos')
    ->name('secretary.students.')
    ->group(function () {
        Route::get('/', [StudentManagementController::class, 'index'])->name('index');
        Route::get('/novo', [StudentManagementController::class, 'create'])->name('create');
        Route::post('/', [StudentManagementController::class, 'store'])->name('store');
        Route::get('/{student}/editar', [StudentManagementController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentManagementController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentManagementController::class, 'destroy'])
            ->whereNumber('student')
            ->middleware('role:secretaria,administrador')
            ->name('destroy');
    });

Route::middleware(['auth', 'role:gestao,secretaria,administrador'])
    ->prefix('administracao/escolas')
    ->name('schools.')
    ->group(function () {
        Route::get('/', [SchoolController::class, 'index'])->name('index');
        Route::post('/', [SchoolController::class, 'store'])->name('store');
        Route::delete('/{school}', [SchoolController::class, 'destroySchool'])
            ->whereNumber('school')
            ->middleware('role:gestao,administrador')
            ->name('destroy');
        Route::post('/turmas', [SchoolController::class, 'storeClass'])->name('classes.store');
        Route::delete('/turmas/{schoolClass}', [SchoolController::class, 'destroyClass'])
            ->whereNumber('schoolClass')
            ->middleware('role:gestao,administrador')
            ->name('classes.destroy');
        Route::post('/turmas/vincular', [SchoolController::class, 'assignExistingClass'])
            ->middleware('role:gestao,administrador')
            ->name('classes.assign');
        Route::post('/usuarios', [SchoolController::class, 'assignUser'])->name('staff.store');
    });

Route::middleware(['auth', 'role:administrador'])
    ->prefix('administracao/contas')
    ->name('admin.accounts.')
    ->group(function () {
        Route::get('/', [AccountPasswordController::class, 'index'])->name('index');
        Route::get('/criar', [AccountPasswordController::class, 'create'])->name('create');
        Route::post('/', [AccountPasswordController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('store');
        Route::get('/{account}/editar', [AccountPasswordController::class, 'edit'])
            ->whereNumber('account')
            ->name('edit');
        Route::put('/{account}', [AccountPasswordController::class, 'update'])
            ->whereNumber('account')
            ->name('update');
        Route::patch('/{account}/situacao', [AccountPasswordController::class, 'updateStatus'])
            ->whereNumber('account')
            ->name('status');
        Route::post('/{account}/senha-temporaria', [AccountPasswordController::class, 'reset'])
            ->whereNumber('account')
            ->middleware('throttle:10,1')
            ->name('password.reset');
    });

Route::middleware(['auth', 'role:gestao,administrador'])
    ->prefix('gestao/relatorios')
    ->name('reports.')
    ->group(function () {
        Route::get('/regional', [EducationReportController::class, 'index'])->name('regional');
        Route::get('/regional/csv', [EducationReportController::class, 'export'])->name('regional.export');
    });

Route::view('/privacidade', 'privacy')->name('privacy');
Route::view('/termos', 'terms')->name('terms');
