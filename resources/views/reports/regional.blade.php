@extends('layouts.app')

@section('title', 'Indicadores regionais — Tríade Digital')
@section('topbar-title', 'Indicadores regionais')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow"><i class="bi bi-bar-chart-line" aria-hidden="true"></i> Gestão da rede</p>
            <h1>Indicadores regionais</h1>
            <p class="page-description">Dados agregados para acompanhamento de frequência, risco de evasão e engajamento familiar.</p>
        </div>
    </div>
    <section class="panel-card">
        <form method="GET" action="{{ route('reports.regional') }}" class="row g-3 align-items-end mb-4">
            <div class="col-12 col-md-4">
                <label class="form-label" for="report-year">Ano letivo</label>
                <input class="form-control" id="report-year" name="year" type="number" min="2000" max="2100" value="{{ $year }}" required>
            </div>
            <div class="col-12 col-md-4"><button class="btn btn-primary w-100" type="submit">Atualizar</button></div>
            <div class="col-12 col-md-4"><a class="btn btn-outline-primary w-100" href="{{ route('reports.regional.export', ['year' => $year]) }}">Exportar CSV anonimizado</a></div>
        </form>
        <div class="table-responsive">
            <table class="table align-middle">
                <caption class="visually-hidden">Indicadores agregados por região para {{ $year }} e comparação com {{ $year - 1 }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Região</th>
                        <th scope="col">Escolas</th>
                        <th scope="col">Estudantes com frequência</th>
                        <th scope="col">Frequências registradas</th>
                        <th scope="col">Ausências</th>
                        <th scope="col">Estudantes com alerta de risco</th>
                        <th scope="col">Taxa de risco em {{ $year }}</th>
                        <th scope="col">Taxa de risco em {{ $year - 1 }}</th>
                        <th scope="col">Redução do risco</th>
                        <th scope="col">Engajamento familiar</th>
                        <th scope="col">Meta de redução do risco ({{ $riskReductionTarget }}%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($regions as $region)
                        @if ($region['suppressed'])
                            <tr>
                                <th scope="row">Dados suprimidos</th>
                                <td colspan="10" class="text-muted">Grupo com menos de 10 estudantes no ano selecionado; valores ocultados.</td>
                            </tr>
                        @else
                            <tr>
                                <th scope="row">{{ $region['region'] }}</th>
                                <td>{{ $region['schools'] }}</td>
                                <td>{{ number_format($region['students']) }}</td>
                                <td>{{ number_format($region['attendance_records']) }}</td>
                                <td>{{ number_format($region['absences']) }}</td>
                                <td>{{ $region['risk_alert_students'] ?? '—' }}</td>
                                <td>{{ $region['risk_rate'] === null ? '—' : number_format($region['risk_rate'], 1, ',', '.').'%' }}</td>
                                <td>{{ $region['previous_risk_rate'] === null ? '—' : number_format($region['previous_risk_rate'], 1, ',', '.').'%' }}</td>
                                <td>{{ $region['risk_reduction'] === null ? '—' : number_format($region['risk_reduction'], 1, ',', '.').'%' }}</td>
                                <td>{{ $region['family_engagement_rate'] === null ? '—' : number_format($region['family_engagement_rate'], 1, ',', '.').'%' }}</td>
                                <td>
                                    @if ($region['risk_reduction_goal_met'] === null)
                                        <span class="badge text-bg-secondary">Sem dados comparáveis</span>
                                    @elseif ($region['risk_reduction_goal_met'])
                                        <span class="badge text-bg-success">Meta atingida</span>
                                    @else
                                        <span class="badge text-bg-warning">Meta não atingida</span>
                                    @endif
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="10" class="text-muted">Cadastre escolas e informe a região para habilitar o relatório.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="small text-muted">
            <p class="mb-1">A taxa de risco é o percentual de estudantes com frequência registrada no ano que receberam ao menos um alerta automático de evasão naquele ano. A redução compara essa taxa com o ano anterior; valores positivos indicam queda. É um indicador de risco, não uma taxa de abandono escolar confirmado.</p>
            <p class="mb-1">A meta é reduzir em pelo menos {{ $riskReductionTarget }}% a taxa de risco em relação ao ano anterior. O resultado é apresentado por região e fica sem classificação quando os dados comparáveis não são suficientes.</p>
            <p class="mb-1">O engajamento familiar é o percentual de responsáveis ativos e autorizados a receber mensagens que confirmaram a leitura de pelo menos um comunicado publicado no ano, entre as famílias de estudantes com frequência registrada no período.</p>
            <p class="mb-0">Regiões com menos de 10 estudantes no ano selecionado são suprimidas na tela e no CSV. Taxas também são ocultadas quando os grupos usados no cálculo são pequenos demais para divulgação agregada. A atribuição histórica à região usa o vínculo atual do estudante; o sistema não mantém histórico de transferências entre turmas ou escolas.</p>
        </div>
    </section>
@endsection
