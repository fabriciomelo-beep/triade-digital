<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasDuplicates = DB::table('attendances')
            ->select('student_id', 'date')
            ->groupBy('student_id', 'date')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasDuplicates) {
            throw new RuntimeException(
                'Há frequências duplicadas por estudante e data. Resolva os registros manualmente antes de aplicar esta migration; nenhum dado foi removido.',
            );
        }

        Schema::table('attendances', function (Blueprint $table): void {
            $table->unique(['student_id', 'date'], 'attendances_student_date_unique');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table): void {
            $table->dropUnique('attendances_student_date_unique');
        });
    }
};
