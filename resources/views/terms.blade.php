@extends('layouts.landing')

@section('title', 'Termos de uso — Tríade Digital')
@section('description', 'Regras básicas para uso institucional do portal Tríade Digital.')

@section('content')
    <section class="container py-5">
        <p class="eyebrow">Uso responsável</p>
        <h1>Termos de uso</h1>
        <p>O acesso ao portal é destinado a pessoas autorizadas pela instituição de ensino. Cada pessoa deve usar sua própria conta, manter a senha em sigilo e consultar somente informações necessárias às suas atribuições ou ao vínculo familiar autorizado.</p>
        <h2>Proteção da comunidade escolar</h2>
        <p>Não publique dados pessoais, documentos ou imagens de estudantes no fórum. Use os comunicados e conversas institucionais para tratar assuntos escolares, respeitando os horários de atendimento configurados.</p>
        <h2>Limite da demonstração</h2>
        <p>Estes termos são informativos para o protótipo. A rede responsável deve revisá-los, definir regras de retenção e publicar a versão oficial antes de disponibilizar o sistema em produção.</p>
        <a class="btn btn-primary mt-3" href="{{ route('home') }}">Voltar ao início</a>
    </section>
@endsection
