<h2 class="h4">Frequência</h2>
<div class="table-responsive mb-4">
    <table class="table table-bordered report-card-attendance">
        <caption class="visually-hidden">Resumo da frequência do estudante</caption>
        <thead>
            <tr>
                <th scope="col">Presenças</th>
                <th scope="col">Faltas</th>
                <th scope="col">Faltas justificadas</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $attendanceSummary->get('presente', 0) }}</td>
                <td>{{ $attendanceSummary->get('ausente', 0) }}</td>
                <td>{{ $attendanceSummary->get('justificada', 0) }}</td>
            </tr>
        </tbody>
    </table>
</div>

<h2 class="h4">Notas</h2>
<div class="table-responsive">
    <table class="table report-card-grades">
        <caption class="visually-hidden">Notas do estudante por componente curricular e avaliação</caption>
        <thead>
            <tr>
                <th scope="col">Data</th>
                <th scope="col">Componente</th>
                <th scope="col">Avaliação</th>
                <th scope="col">Nota</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($student->grades as $grade)
                <tr>
                    <td>{{ $grade->date->format('d/m/Y') }}</td>
                    <td>{{ $grade->subject }}</td>
                    <td>{{ $grade->assessment }}</td>
                    <td>{{ number_format((float) $grade->grade, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Nenhuma nota registrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
