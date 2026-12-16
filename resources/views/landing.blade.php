@extends('layouts.landing')

@section('title', 'Tríade Digital — Gestão escolar conectada')

@section('content')
    <section class="landing-hero" aria-labelledby="landing-title">
        <div class="landing-container landing-hero-grid">
            <div class="landing-hero-copy" data-aos="fade-up">
                <p class="landing-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> Conexão que transforma</p>
                <h1 id="landing-title">Transformando a gestão escolar e combatendo a evasão.</h1>
                <p class="landing-hero-description">
                    Um espaço para aproximar educadores, gestão e famílias, acompanhar a frequência e agir cedo quando um estudante precisa de apoio.
                </p>
                <div class="landing-hero-actions">
                    <a class="btn btn-primary btn-lg" href="{{ route('login') }}">
                        Acessar o Portal <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="btn btn-outline-primary btn-lg" href="#funcionalidades">
                        Conheça a plataforma
                    </a>
                </div>
                <p class="landing-hero-note"><i class="bi bi-shield-check" aria-hidden="true"></i> Informação escolar organizada para apoiar decisões mais próximas.</p>
            </div>

            <div class="landing-hero-art" role="img" aria-label="Ilustração da plataforma conectando frequência, busca ativa e comunicados escolares" data-aos="fade-up" data-aos-delay="100">
                <div class="landing-preview-card">
                    <div class="landing-preview-header">
                        <span class="landing-preview-logo"><img src="{{ asset('images/brand-logo.svg') }}" alt=""></span>
                        <span><strong>Tríade Digital</strong><small>Visão integrada da escola</small></span>
                        <i class="bi bi-three-dots" aria-hidden="true"></i>
                    </div>
                    <div class="landing-preview-intro">
                        <span class="landing-preview-kicker">Acompanhamento escolar</span>
                        <strong>Cada estudante importa.</strong>
                    </div>
                    <div class="landing-preview-item">
                        <span class="landing-preview-icon preview-blue"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
                        <span><strong>Frequência</strong><small>Registro da rotina escolar</small></span>
                        <i class="bi bi-check-circle-fill preview-check" aria-hidden="true"></i>
                    </div>
                    <div class="landing-preview-item">
                        <span class="landing-preview-icon preview-green"><i class="bi bi-heart-pulse" aria-hidden="true"></i></span>
                        <span><strong>Busca ativa</strong><small>Atenção aos sinais de risco</small></span>
                        <i class="bi bi-arrow-up-right preview-arrow" aria-hidden="true"></i>
                    </div>
                    <div class="landing-preview-item">
                        <span class="landing-preview-icon preview-green"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
                        <span><strong>Comunicados</strong><small>Família e escola em contato</small></span>
                        <i class="bi bi-check-circle-fill preview-check" aria-hidden="true"></i>
                    </div>
                    <div class="landing-preview-footer"><i class="bi bi-shield-check" aria-hidden="true"></i> Acompanhamento com propósito</div>
                </div>
                <div class="landing-floating-note">
                    <span><i class="bi bi-people-fill" aria-hidden="true"></i></span>
                    <span><strong>Escola, Família e Estudante</strong><small>Uma parceria importante</small></span>
                </div>
            </div>
        </div>
    </section>

    <section class="landing-features section-space" id="funcionalidades" aria-labelledby="features-title">
        <div class="landing-container">
            <div class="landing-section-heading">
                <p class="landing-eyebrow landing-features-eyebrow"><i class="bi bi-grid" aria-hidden="true"></i> Um só lugar, mais conexão</p>
                <h2 id="features-title">Apoio para cada etapa da rotina escolar</h2>
                <p>Ferramentas pensadas para organizar informações e fortalecer o acompanhamento de cada estudante.</p>
            </div>

            <div class="row g-4 landing-feature-grid">
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up">
                    <article class="landing-feature-card h-100">
                        <span class="landing-feature-icon feature-blue"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
                        <h3>Diário de Classe</h3>
                        <p>Registre a frequência da turma com um fluxo simples, claro e integrado ao acompanhamento escolar.</p>
                        <span class="landing-feature-tag">Rotina organizada</span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="80">
                    <article class="landing-feature-card h-100">
                        <span class="landing-feature-icon feature-green"><i class="bi bi-heart-pulse" aria-hidden="true"></i></span>
                        <h3>Alerta Precoce de Evasão</h3>
                        <p>Identifique sequências de faltas e ajude a equipe a iniciar a busca ativa no momento certo.</p>
                        <span class="landing-feature-tag">Atenção preventiva</span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="160">
                    <article class="landing-feature-card h-100">
                        <span class="landing-feature-icon feature-blue"><i class="bi bi-chat-dots" aria-hidden="true"></i></span>
                        <h3>Comunicação Direta</h3>
                        <p>Compartilhe comunicados da escola e acompanhe a confirmação de leitura pela família e pela equipe.</p>
                        <span class="landing-feature-tag">Escola e família</span>
                    </article>
                </div>
                <div class="col-12 col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="240">
                    <article class="landing-feature-card h-100">
                        <span class="landing-feature-icon feature-green"><i class="bi bi-people" aria-hidden="true"></i></span>
                        <h3>Fórum de Estudos</h3>
                        <p>Um espaço planejado para estimular a colaboração, a troca de ideias e o apoio entre estudantes.</p>
                        <span class="landing-feature-tag">Aprendizagem coletiva</span>
                    </article>
                </div>
            </div>

            <section class="landing-testimonials" id="depoimentos" aria-labelledby="testimonials-title">
                <div class="landing-section-heading">
                    <p class="landing-eyebrow"><i class="bi bi-chat-heart" aria-hidden="true"></i> Vozes da comunidade escolar</p>
                    <h2 id="testimonials-title">Quem usa, aprova</h2>
                    <p>Depoimentos fictícios e avatares ilustrativos mostram como a plataforma pode apoiar a comunidade escolar.</p>
                </div>

                <div class="row g-4 landing-testimonial-grid">
                    <div class="col-12 col-md-4" data-aos="fade-up">
                        <article class="landing-testimonial-card h-100">
                            <i class="bi bi-quote landing-testimonial-quote" aria-hidden="true"></i>
                            <blockquote>
                                <p>Com o diário de classe, registro a frequência de forma mais rápida e organizada. Assim, tenho mais tempo para preparar aulas dinâmicas e acompanhar a turma.</p>
                            </blockquote>
                            <footer class="landing-testimonial-author">
                                <span class="landing-testimonial-avatar avatar-blue" aria-hidden="true">R</span>
                                <div>
                                    <h3>Ricardo</h3>
                                    <p>Professor de Educação Física</p>
                                </div>
                            </footer>
                        </article>
                    </div>
                    <div class="col-12 col-md-4" data-aos="fade-up" data-aos-delay="80">
                        <article class="landing-testimonial-card h-100">
                            <i class="bi bi-quote landing-testimonial-quote" aria-hidden="true"></i>
                            <blockquote>
                                <p>Os alertas ajudam a identificar uma sequência de faltas e a procurar a família mais cedo. Assim, a escola pode entender a situação e combinar formas de apoiar o estudante.</p>
                            </blockquote>
                            <footer class="landing-testimonial-author">
                                <span class="landing-testimonial-avatar avatar-green" aria-hidden="true">M</span>
                                <div>
                                    <h3>Márcia</h3>
                                    <p>Coordenadora pedagógica</p>
                                </div>
                            </footer>
                        </article>
                    </div>
                    <div class="col-12 col-md-4" data-aos="fade-up" data-aos-delay="160">
                        <article class="landing-testimonial-card h-100">
                            <i class="bi bi-quote landing-testimonial-quote" aria-hidden="true"></i>
                            <blockquote>
                                <p>Recebo os comunicados pelo celular e posso confirmar a leitura facilmente. Isso me mantém informada e mais próxima da escola do meu filho.</p>
                            </blockquote>
                            <footer class="landing-testimonial-author">
                                <span class="landing-testimonial-avatar avatar-blue" aria-hidden="true">C</span>
                                <div>
                                    <h3>Camila</h3>
                                    <p>Mãe de estudante</p>
                                </div>
                            </footer>
                        </article>
                    </div>
                </div>
            </section>
        </div>
    </section>

    <section class="landing-impact" aria-labelledby="impact-title" data-aos="fade-up">
        <div class="landing-container landing-impact-grid">
            <div class="landing-impact-copy">
                <p class="landing-eyebrow landing-eyebrow-light"><i class="bi bi-compass" aria-hidden="true"></i> Presença que faz diferença</p>
                <h2 id="impact-title">A busca ativa começa com atenção e diálogo.</h2>
                <p>Quando a escola acompanha a frequência e mantém a família por perto, pode perceber dificuldades mais cedo e construir caminhos para que cada estudante continue aprendendo.</p>
                <a class="btn btn-light btn-lg" href="{{ route('login') }}">
                    Acesse o portal <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="landing-impact-points" aria-label="Princípios da busca ativa">
                <div class="landing-impact-point">
                    <span><i class="bi bi-eye" aria-hidden="true"></i></span>
                    <div><strong>Perceber</strong><small>Acompanhar sinais e mudanças na rotina.</small></div>
                </div>
                <div class="landing-impact-point">
                    <span><i class="bi bi-chat-heart" aria-hidden="true"></i></span>
                    <div><strong>Dialogar</strong><small>Aproximar escola, estudante e família.</small></div>
                </div>
                <div class="landing-impact-point">
                    <span><i class="bi bi-signpost-split" aria-hidden="true"></i></span>
                    <div><strong>Apoiar</strong><small>Construir juntos os próximos passos.</small></div>
                </div>
            </div>
        </div>
    </section>
@endsection
