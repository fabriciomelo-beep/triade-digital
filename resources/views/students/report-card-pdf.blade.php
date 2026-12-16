<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Boletim de {{ $student->name }}</title>
    <style>
        @page { margin: 28px; }
        body { color: #1f2937; font-family: "DejaVu Sans", sans-serif; font-size: 10pt; }
        h1 { border-bottom: 2px solid #1d4ed8; color: #16356b; font-size: 20pt; margin: 0 0 14px; padding-bottom: 9px; }
        h2 { color: #16356b; font-size: 13pt; margin: 20px 0 8px; }
        p { margin: 4px 0; }
        .student-details { margin-bottom: 20px; }
        .student-details strong { display: inline-block; min-width: 90px; }
        table { border-collapse: collapse; margin-bottom: 16px; width: 100%; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; text-align: left; }
        th { background: #eff6ff; color: #16356b; }
        .report-card-attendance th, .report-card-attendance td { text-align: center; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        caption { color: #475569; margin-bottom: 5px; text-align: left; }
        .issued-at { color: #475569; font-size: 9pt; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Boletim escolar</h1>
    <div class="student-details">
        <p><strong>Estudante:</strong> {{ $student->name }}</p>
        <p><strong>Escola:</strong> {{ $student->schoolClass->school?->name ?? 'Tríade Digital' }}</p>
        <p><strong>Turma:</strong> {{ $student->schoolClass->name }} · {{ $student->schoolClass->year }}</p>
    </div>

    @include('students.partials.report-card-content')

    <p class="issued-at">Documento escolar confidencial · Emitido em {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>
