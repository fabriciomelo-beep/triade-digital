<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('municipality');
            $table->string('region')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->change();
            $table->foreignId('school_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true)->after('school_id');
            $table->boolean('must_change_password')->default(false)->after('is_active');
            $table->timestamp('privacy_notice_acknowledged_at')->nullable()->after('must_change_password');
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        Schema::table('students', function (Blueprint $table) {
            $table->string('guardian_email')->nullable()->after('guardian_phone');
            $table->foreignId('user_id')->nullable()->unique()->after('class_id')->constrained()->nullOnDelete();
        });

        Schema::table('announcements', function (Blueprint $table) {
            $table->foreignId('target_school_id')->nullable()->after('target_class_id')->constrained('schools')->nullOnDelete();
            $table->foreignId('target_student_id')->nullable()->after('target_school_id')->constrained('students')->nullOnDelete();
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->date('first_absence_on')->nullable()->after('description');
            $table->date('last_absence_on')->nullable()->after('first_absence_on');
            $table->timestamp('resolved_at')->nullable()->after('is_resolved');
        });

        Schema::create('student_guardians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('relationship')->default('responsável');
            $table->boolean('can_view_records')->default(true);
            $table->boolean('can_receive_messages')->default(true);
            $table->timestamps();
            $table->unique(['student_id', 'user_id']);
        });

        Schema::create('class_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('subject');
            $table->string('title');
            $table->text('description');
            $table->timestamps();
            $table->index(['class_id', 'date']);
        });

        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('subject');
            $table->string('assessment');
            $table->decimal('grade', 5, 2);
            $table->timestamps();
            $table->index(['student_id', 'date']);
        });

        Schema::create('student_occurrences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('type');
            $table->text('description');
            $table->timestamps();
            $table->index(['student_id', 'date']);
        });

        Schema::create('chat_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('weekday');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['user_id', 'weekday']);
        });

        Schema::create('chat_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guardian_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['student_id', 'guardian_id', 'staff_id']);
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('chat_conversations')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['conversation_id', 'created_at']);
        });

        Schema::create('forum_topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject');
            $table->string('title');
            $table->text('body');
            $table->boolean('is_locked')->default(false);
            $table->timestamps();
        });

        Schema::create('forum_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forum_topic_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('alert_followups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('action');
            $table->text('notes')->nullable();
            $table->timestamp('contacted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_followups');
        Schema::dropIfExists('forum_replies');
        Schema::dropIfExists('forum_topics');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_conversations');
        Schema::dropIfExists('chat_schedules');
        Schema::dropIfExists('student_occurrences');
        Schema::dropIfExists('grades');
        Schema::dropIfExists('class_contents');
        Schema::dropIfExists('student_guardians');

        Schema::table('announcements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('target_student_id');
            $table->dropConstrainedForeignId('target_school_id');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->dropColumn(['first_absence_on', 'last_absence_on', 'resolved_at']);
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn('guardian_email');
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('school_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
            $table->dropColumn(['must_change_password', 'privacy_notice_acknowledged_at']);
            $table->dropConstrainedForeignId('school_id');
            $table->enum('role', ['professor', 'coordenacao', 'direcao', 'secretaria', 'gestao'])->change();
        });

        Schema::dropIfExists('schools');
    }
};
