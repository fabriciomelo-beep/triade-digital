<nav class="sidebar-navigation" aria-label="Navegação da aplicação">
    <p class="sidebar-section-label">Menu principal</p>

    <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif href="{{ route('dashboard') }}">
        <i class="bi bi-grid-1x2" aria-hidden="true"></i>
        <span>Painel inicial</span>
    </a>

    @if (auth()->user()->role === 'professor')
        <a class="sidebar-link {{ request()->routeIs('attendance.index') ? 'active' : '' }}" @if (request()->routeIs('attendance.index')) aria-current="page" @endif href="{{ route('attendance.index') }}">
            <i class="bi bi-journal-check" aria-hidden="true"></i>
            <span>Diário de classe</span>
        </a>
        <a class="sidebar-link {{ request()->routeIs('attendance.journal.*') ? 'active' : '' }}" @if (request()->routeIs('attendance.journal.*')) aria-current="page" @endif href="{{ route('attendance.journal.index') }}">
            <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
            <span>Conteúdos e notas</span>
        </a>
    @endif

    @if (in_array(auth()->user()->role, ['secretaria', 'direcao', 'coordenacao', 'administrador'], true))
        <a class="sidebar-link {{ request()->routeIs('secretary.students.*') ? 'active' : '' }}" @if (request()->routeIs('secretary.students.*')) aria-current="page" @endif href="{{ route('secretary.students.index') }}">
            <i class="bi bi-person-vcard" aria-hidden="true"></i>
            <span>Alunos e responsáveis</span>
        </a>
    @endif

    @if (in_array(auth()->user()->role, ['responsavel', 'aluno'], true))
        <a class="sidebar-link {{ request()->routeIs('students.portal', 'students.report-card') ? 'active' : '' }}" @if (request()->routeIs('students.portal', 'students.report-card')) aria-current="page" @endif href="{{ route('students.portal') }}">
            <i class="bi bi-house-heart" aria-hidden="true"></i>
            <span>{{ auth()->user()->role === 'aluno' ? 'Meu boletim' : 'Área da família' }}</span>
        </a>
    @endif

    @if (in_array(auth()->user()->role, ['coordenacao', 'administrador'], true))
        <a class="sidebar-link {{ request()->routeIs('coordinator.alerts.*') ? 'active' : '' }}" @if (request()->routeIs('coordinator.alerts.*')) aria-current="page" @endif href="{{ route('coordinator.alerts.index') }}">
            <i class="bi bi-exclamation-diamond" aria-hidden="true"></i>
            <span>Painel de evasão</span>
        </a>
    @endif

    @if (auth()->user()->hasGlobalSchoolAccess())
        <a class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" @if (request()->routeIs('reports.*')) aria-current="page" @endif href="{{ route('reports.regional') }}">
            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
            <span>Relatórios regionais</span>
        </a>
    @endif

    <a class="sidebar-link {{ request()->routeIs('announcements.index') ? 'active' : '' }}" @if (request()->routeIs('announcements.index')) aria-current="page" @endif href="{{ route('announcements.index') }}">
        <i class="bi bi-megaphone" aria-hidden="true"></i>
        <span>Comunicados</span>
    </a>

    @if (auth()->user()->role === 'professor' || (in_array(auth()->user()->role, ['secretaria', 'direcao', 'coordenacao', 'administrador'], true) && (auth()->user()->school_id || auth()->user()->hasGlobalSchoolAccess())))
        <a class="sidebar-link {{ request()->routeIs('announcements.create') ? 'active' : '' }}" @if (request()->routeIs('announcements.create')) aria-current="page" @endif href="{{ route('announcements.create') }}">
            <i class="bi bi-plus-square" aria-hidden="true"></i>
            <span>Publicar comunicado</span>
        </a>
    @endif

    @if (in_array(auth()->user()->role, ['professor', 'coordenacao', 'direcao', 'secretaria', 'gestao', 'administrador', 'responsavel'], true))
        <a class="sidebar-link {{ request()->routeIs('chat.*') ? 'active' : '' }}" @if (request()->routeIs('chat.*')) aria-current="page" @endif href="{{ route('chat.index') }}">
            <i class="bi bi-chat-dots" aria-hidden="true"></i>
            <span>Comunicação com famílias</span>
        </a>
    @endif

    @if (in_array(auth()->user()->role, ['professor', 'coordenacao', 'direcao', 'gestao', 'administrador', 'aluno'], true))
    <a class="sidebar-link {{ request()->routeIs('forum.*') ? 'active' : '' }}" @if (request()->routeIs('forum.*')) aria-current="page" @endif href="{{ route('forum.index') }}">
        <i class="bi bi-chat-square-text" aria-hidden="true"></i>
        <span>Fórum de estudos</span>
    </a>
    @endif

    @if (in_array(auth()->user()->role, ['gestao', 'secretaria', 'administrador'], true))
        <a class="sidebar-link {{ request()->routeIs('schools.*') ? 'active' : '' }}" @if (request()->routeIs('schools.*')) aria-current="page" @endif href="{{ route('schools.index') }}">
            <i class="bi bi-buildings" aria-hidden="true"></i>
            <span>Escolas e turmas</span>
        </a>
    @endif

    @if (auth()->user()->role === 'administrador')
        <a class="sidebar-link {{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}" @if (request()->routeIs('admin.accounts.*')) aria-current="page" @endif href="{{ route('admin.accounts.index') }}">
            <i class="bi bi-key" aria-hidden="true"></i>
            <span>Contas e senhas</span>
        </a>
    @endif

</nav>
