@extends('layouts.landing')

@section('title', 'Privacidade — Tríade Digital')
@section('description', 'Informações sobre privacidade e tratamento de dados no portal Tríade Digital.')

@section('content')
    <section class="container py-5">
        <p class="eyebrow">Transparência</p>
        <h1>Privacidade e proteção de dados</h1>
        <p>Este portal demonstra recursos de gestão escolar. Em uma implantação real, a Secretaria de Educação e cada escola devem definir e publicar a política de privacidade, as finalidades e bases legais do tratamento, os prazos de retenção, os canais para exercício de direitos e os procedimentos para dados de crianças e adolescentes.</p>
        <h2>Dados escolares</h2>
        <p>Dados de frequência, notas, responsáveis e mensagens são informações pessoais. O acesso deve ser limitado ao perfil autorizado e ao vínculo escolar, e as credenciais devem ser entregues por canal seguro.</p>
        <h2>Limites desta demonstração</h2>
        <p>Esta página é informativa e não substitui uma política aprovada por assessoria jurídica, nem comprova por si só conformidade com a LGPD, a PNED ou regras municipais.</p>
        <a class="btn btn-primary mt-3" href="{{ route('home') }}">Voltar ao início</a>
    </section>
@endsection
