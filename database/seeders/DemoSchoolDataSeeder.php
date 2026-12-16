<?php

namespace Database\Seeders;

use App\Models\Alert;
use App\Models\AlertFollowup;
use App\Models\Announcement;
use App\Models\AnnouncementRead;
use App\Models\Attendance;
use App\Models\ClassContent;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\ChatSchedule;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use App\Models\Grade;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentOccurrence;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoSchoolDataSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Os dados escolares de demonstração só podem ser criados em ambiente local ou de testes.');
        }

        $schools = collect([
            [
                'email' => 'demo.escola@triadedigital.local',
                'name' => 'Escola Municipal Jardim das Flores',
                'municipality' => 'Campinas',
                'region' => 'SP',
                'address' => 'Rua das Acácias, 120 - Jardim Primavera',
            ],
            [
                'email' => 'demo.escola2@triadedigital.local',
                'name' => 'Escola Municipal Parque das Águas',
                'municipality' => 'Campinas',
                'region' => 'SP',
                'address' => 'Avenida das Palmeiras, 450 - Parque das Flores',
            ],
            [
                'email' => 'demo.escola3@triadedigital.local',
                'name' => 'Escola Municipal Vila Nova',
                'municipality' => 'Campinas',
                'region' => 'SP',
                'address' => 'Rua dos Ipês, 85 - Vila Nova',
            ],
        ])->map(fn (array $attributes) => School::query()->updateOrCreate(
            ['email' => $attributes['email']],
            $attributes,
        ));
        $school = $schools->first();

        $emails = [
            'professor' => 'professor@triadedigital.local',
            'coordenacao' => 'coordenacao@triadedigital.local',
            'direcao' => 'direcao@triadedigital.local',
            'secretaria' => 'secretaria@triadedigital.local',
        ];
        $staff = User::query()->whereIn('email', array_values($emails))->get()->keyBy('email');

        if ($staff->count() !== count($emails)) {
            throw new RuntimeException('Crie as contas de demonstração antes de criar os dados escolares.');
        }

        foreach ($emails as $role => $email) {
            $user = $staff->get($email);

            if ($user->role !== $role) {
                throw new RuntimeException("A conta {$email} não tem o perfil esperado para os dados de demonstração.");
            }

            if ($user->school_id !== null && (int) $user->school_id !== (int) $school->id) {
                throw new RuntimeException("A conta {$email} já está vinculada a outra escola.");
            }

            $user->school_id = $school->id;
            $user->save();
        }

        $teacher = $staff->get($emails['professor']);
        $principal = $staff->get($emails['direcao']);

        $classes = collect([
            ['name' => '5º Ano A', 'shift' => 'Manhã'],
            ['name' => '5º Ano B', 'shift' => 'Tarde'],
            ['name' => '6º Ano A', 'shift' => 'Manhã'],
        ])->map(function (array $attributes, int $index) use ($schools, $school): SchoolClass {
            $targetSchoolId = $schools->get($index)->id;
            $class = SchoolClass::query()
                ->where('school_id', $targetSchoolId)
                ->where('name', $attributes['name'])
                ->first();

            if (! $class && $index > 0) {
                $class = SchoolClass::query()
                    ->where('school_id', $school->id)
                    ->where('name', $attributes['name'])
                    ->first();
            }

            if (! $class) {
                $class = new SchoolClass;
            }

            $class->school_id = $targetSchoolId;
            $class->name = $attributes['name'];
            $class->year = now()->year;
            $class->shift = $attributes['shift'];
            $class->save();

            return $class;
        });
        $class = $classes->first();

        $teachers = collect([$teacher]);
        foreach ([1, 2] as $index) {
            $teachers->push($this->demoAccount(
                ['Fernanda Oliveira', 'Marcos Almeida'][$index - 1],
                ['fernanda.oliveira@triadedigital.local', 'marcos.almeida@triadedigital.local'][$index - 1],
                'professor',
                (int) $schools->get($index)->id,
                false,
            ));
        }

        foreach ($teachers as $index => $classTeacher) {
            $classTeacher->classes()->sync([$classes->get($index)->id]);
        }

        $students = collect([
            [
                'legacy_name' => 'Ana Demonstração',
                'name' => 'Ana Clara Martins',
                'guardian_name' => 'Mariana Martins',
                'guardian_phone' => '19987650001',
                'guardian_email' => 'mariana.martins@triadedigital.local',
                'student_email' => 'ana.martins@triadedigital.local',
                'relationship' => 'Mãe',
            ],
            [
                'legacy_name' => 'Bruno Demonstração',
                'name' => 'Bruno Henrique Costa',
                'guardian_name' => 'Patrícia Costa',
                'guardian_phone' => '19987650002',
                'guardian_email' => 'patricia.costa@triadedigital.local',
                'student_email' => 'bruno.costa@triadedigital.local',
                'relationship' => 'Mãe',
            ],
            [
                'legacy_name' => 'Caio Demonstração',
                'name' => 'Caio Eduardo Nunes',
                'guardian_name' => 'Renato Nunes',
                'guardian_phone' => '19987650003',
                'guardian_email' => 'renato.nunes@triadedigital.local',
                'student_email' => 'caio.nunes@triadedigital.local',
                'relationship' => 'Pai',
            ],
        ])->map(function (array $attributes, int $index) use ($classes, $schools): array {
            $classId = $classes->get($index)->id;
            $student = Student::query()->where('name', $attributes['legacy_name'])->first()
                ?? Student::query()->firstOrNew(['class_id' => $classId, 'name' => $attributes['name']]);

            $student->fill([
                'class_id' => $classId,
                'name' => $attributes['name'],
                'guardian_name' => $attributes['guardian_name'],
                'guardian_phone' => $attributes['guardian_phone'],
                'guardian_email' => $attributes['guardian_email'],
                'status' => 'ativo',
            ]);
            $student->save();

            $guardian = $this->demoAccount(
                $attributes['guardian_name'],
                $attributes['guardian_email'],
                'responsavel',
                (int) $schools->get($index)->id,
                true,
            );
            $studentAccount = $this->demoAccount(
                $attributes['name'],
                $attributes['student_email'],
                'aluno',
                (int) $schools->get($index)->id,
                true,
            );

            $student->guardians()->sync([
                $guardian->id => [
                    'relationship' => $attributes['relationship'],
                    'can_view_records' => true,
                    'can_receive_messages' => true,
                ],
            ]);
            $student->user_id = $studentAccount->id;
            $student->save();

            return [
                'student' => $student,
                'guardian' => $guardian,
                'student_account' => $studentAccount,
            ];
        });
        $family = $students;
        $students = $family->pluck('student');
        $guardians = $family->pluck('guardian');
        $studentAccounts = $family->pluck('student_account');

        $dates = collect([today()->subDays(2), today()->subDay(), today()]);
        $attendanceStatuses = [
            ['ausente', 'ausente', 'ausente'],
            ['presente', 'justificada', 'presente'],
            ['presente', 'presente', 'presente'],
        ];

        foreach ($dates as $dateIndex => $date) {
            foreach ($students as $studentIndex => $student) {
                $attendance = Attendance::query()
                    ->where('student_id', $student->id)
                    ->whereDate('date', $date->toDateString())
                    ->first() ?? new Attendance;
                $attendance->student_id = $student->id;
                $attendance->date = $date->toDateString();
                $attendance->user_id = $teachers->get($studentIndex)->id;
                $attendance->status = $attendanceStatuses[$studentIndex][$dateIndex];
                $attendance->save();
            }
        }

        $atRiskStudent = $students->first();
        $alert = Alert::query()->firstOrCreate(
            ['student_id' => $atRiskStudent->id, 'type' => 'evasao', 'is_resolved' => false],
            [
                'first_absence_on' => $dates->first()->toDateString(),
                'last_absence_on' => $dates->last()->toDateString(),
                'description' => 'Ausência nas três datas mais recentes com chamada registrada.',
            ],
        );

        $alert->update([
            'first_absence_on' => $dates->first()->toDateString(),
            'last_absence_on' => $dates->last()->toDateString(),
            'description' => 'Ausência nas três datas mais recentes com chamada registrada.',
        ]);

        AlertFollowup::query()->firstOrCreate(
            [
                'alert_id' => $alert->id,
                'user_id' => $staff->get($emails['coordenacao'])->id,
                'action' => 'telefonema',
                'notes' => 'Contato realizado com a família para compreender as ausências e combinar o acompanhamento.',
            ],
            ['contacted_at' => now()],
        );

        foreach ($students as $index => $student) {
            $grade = Grade::query()
                ->where('student_id', $student->id)
                ->whereDate('date', today()->toDateString())
                ->where('subject', 'Matemática')
                ->where('assessment', 'Atividade diagnóstica')
                ->first() ?? new Grade;
            $grade->student_id = $student->id;
            $grade->user_id = $teachers->get($index)->id;
            $grade->date = today()->toDateString();
            $grade->subject = 'Matemática';
            $grade->assessment = 'Atividade diagnóstica';
            $grade->grade = [8.5, 7.0, 6.5][$index];
            $grade->save();

            $occurrenceType = ['aprendizagem', 'participacao', 'convivencia'][$index];
            $occurrence = StudentOccurrence::query()
                ->where('student_id', $student->id)
                ->where('user_id', $teachers->get($index)->id)
                ->whereDate('date', today()->toDateString())
                ->where('type', $occurrenceType)
                ->first() ?? new StudentOccurrence;
            $occurrence->student_id = $student->id;
            $occurrence->user_id = $teachers->get($index)->id;
            $occurrence->date = today()->toDateString();
            $occurrence->type = $occurrenceType;
            $occurrence->description = [
                    'Participa das atividades e acompanha as orientações da turma.',
                    'Contribui com perguntas e exemplos durante as atividades.',
                    'Trabalha em colaboração com os colegas nas atividades em grupo.',
                ][$index];
            $occurrence->save();

            ChatSchedule::query()->updateOrCreate(
                ['user_id' => $teachers->get($index)->id, 'weekday' => 1],
                ['starts_at' => '09:00:00', 'ends_at' => '16:00:00', 'is_active' => true],
            );
            for ($weekday = 2; $weekday <= 5; $weekday++) {
                ChatSchedule::query()->updateOrCreate(
                    ['user_id' => $teachers->get($index)->id, 'weekday' => $weekday],
                    ['starts_at' => '09:00:00', 'ends_at' => '16:00:00', 'is_active' => true],
                );
            }

            $guardian = $guardians->get($index);
            $studentAccount = $studentAccounts->get($index);
            $conversation = ChatConversation::query()->firstOrCreate([
                'student_id' => $student->id,
                'guardian_id' => $guardian->id,
                'staff_id' => $teachers->get($index)->id,
            ]);
            ChatMessage::query()->firstOrCreate(
                [
                    'conversation_id' => $conversation->id,
                    'sender_id' => $teachers->get($index)->id,
                    'body' => "Olá, {$guardian->name}. Este é o canal institucional para acompanhar a rotina escolar de {$student->name}.",
                ],
                ['read_at' => now()],
            );
            ChatMessage::query()->firstOrCreate(
                [
                    'conversation_id' => $conversation->id,
                    'sender_id' => $guardian->id,
                    'body' => 'Obrigada pelo contato. Vou acompanhar os comunicados e as atividades pelo portal.',
                ],
            );
        }

        foreach ($classes as $index => $class) {
            $content = ClassContent::query()
                ->where('class_id', $class->id)
                ->where('user_id', $teachers->get($index)->id)
                ->whereDate('date', today()->toDateString())
                ->where('subject', 'Matemática')
                ->where('title', 'Resolução de problemas')
                ->first() ?? new ClassContent;
            $content->class_id = $class->id;
            $content->user_id = $teachers->get($index)->id;
            $content->date = today()->toDateString();
            $content->subject = 'Matemática';
            $content->title = 'Resolução de problemas';
            $content->description = 'Leitura de situações-problema e estratégias de cálculo mental.';
            $content->save();
        }

        $legacyAnnouncement = Announcement::query()
            ->where('user_id', $principal->id)
            ->whereIn('title', [
                'Comunicado de demonstração',
                'Reunião de responsáveis do 5º ano',
                'Encontro com as famílias - 5º Ano A',
            ])
            ->first();

        foreach ($classes as $index => $class) {
            $teacherForClass = $teachers->get($index);
            $title = "Encontro com as famílias - {$class->name}";
            $announcement = $index === 0 && $legacyAnnouncement
                ? $legacyAnnouncement
                : Announcement::query()->firstOrNew([
                    'user_id' => $teacherForClass->id,
                    'title' => $title,
                ]);
            $announcement->user_id = $teacherForClass->id;
            $announcement->title = $title;
            $announcement->content = 'A reunião de responsáveis será realizada na próxima quinta-feira, às 18h30, na escola. Confirme a leitura e consulte a equipe em caso de dúvidas.';
            $announcement->target_class_id = $class->id;
            $announcement->target_school_id = null;
            $announcement->target_student_id = null;
            $announcement->save();

            foreach ([$guardians->get($index), $studentAccounts->get($index)] as $recipient) {
                AnnouncementRead::query()->updateOrCreate(
                    ['announcement_id' => $announcement->id, 'user_id' => $recipient->id],
                    ['read_at' => now()],
                );
            }
        }

        $topic = ForumTopic::query()
            ->where('user_id', $teacher->id)
            ->whereIn('title', [
                'Boas-vindas ao fórum da turma',
                'Como apoiar a rotina de estudos em casa?',
            ])
            ->first() ?? new ForumTopic;
        $topic->user_id = $teacher->id;
        $topic->title = 'Como apoiar a rotina de estudos em casa?';
        $topic->subject = 'organizacao';
        $topic->body = 'Quais estratégias ajudam a manter uma rotina de estudos em casa? Compartilhe sugestões práticas com a comunidade escolar.';
        $topic->save();

        foreach ($studentAccounts as $index => $studentAccount) {
            ForumReply::query()->firstOrCreate(
                ['forum_topic_id' => $topic->id, 'user_id' => $studentAccount->id],
                ['body' => [
                    'Organizar um horário curto para revisar as atividades tem me ajudado.',
                    'Separar os materiais antes de começar deixa o estudo mais tranquilo.',
                    'Fazer pequenas pausas ajuda a manter a concentração.',
                ][$index]],
            );
        }
    }

    private function demoAccount(
        string $name,
        string $email,
        string $role,
        int $schoolId,
        bool $mustChangePassword,
    ): User {
        $account = User::query()->firstOrNew(['email' => $email]);

        if ($account->exists && $account->role !== $role) {
            throw new RuntimeException("A conta {$email} já existe com outro perfil.");
        }

        $account->name = $name;
        $account->password = 'password';
        $account->role = $role;
        $account->school_id = $schoolId;
        $account->is_active = true;
        $account->must_change_password = $mustChangePassword;
        $account->save();

        return $account;
    }
}
