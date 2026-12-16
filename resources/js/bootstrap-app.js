import 'bootstrap';

const attendanceForm = document.querySelector('[data-attendance-form]');

if (attendanceForm) {
    const rows = Array.from(attendanceForm.querySelectorAll('[data-attendance-row]'));
    const countPresent = document.querySelector('[data-count-present]');
    const countAbsent = document.querySelector('[data-count-absent]');
    const countJustified = document.querySelector('[data-count-justified]');

    const updateAttendanceCounts = () => {
        const counts = { presente: 0, ausente: 0, justificada: 0 };

        rows.forEach((row) => {
            const selected = row.querySelector('input[type="radio"]:checked');

            if (selected) {
                counts[selected.value] += 1;
            }
        });

        if (countPresent) countPresent.textContent = counts.presente;
        if (countAbsent) countAbsent.textContent = counts.ausente;
        if (countJustified) countJustified.textContent = counts.justificada;
    };

    attendanceForm.addEventListener('change', updateAttendanceCounts);
    updateAttendanceCounts();

    attendanceForm.addEventListener('keydown', (event) => {
        if (event.altKey || event.ctrlKey || event.metaKey) return;

        const statusByShortcut = { p: 'presente', a: 'ausente', j: 'justificada' };
        const status = statusByShortcut[event.key.toLocaleLowerCase('pt-BR')];
        const row = event.target instanceof Element ? event.target.closest('[data-attendance-row]') : null;
        const choice = row?.querySelector(`input[value="${status}"]`);

        if (!status || !choice) return;

        event.preventDefault();
        if (!choice.checked) {
            choice.checked = true;
            choice.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

    document.querySelector('[data-mark-all-present]')?.addEventListener('click', () => {
        rows.forEach((row) => {
            const present = row.querySelector('input[value="presente"]');
            present.checked = true;
        });

        updateAttendanceCounts();
    });

    document.querySelector('[data-student-search]')?.addEventListener('input', (event) => {
        const searchTerm = event.currentTarget.value.trim().toLocaleLowerCase('pt-BR');
        let visibleRows = 0;

        rows.forEach((row) => {
            row.hidden = !row.dataset.studentName.includes(searchTerm);
            visibleRows += row.hidden ? 0 : 1;
        });

        const emptyMessage = document.querySelector('[data-search-empty]');

        if (emptyMessage) emptyMessage.hidden = visibleRows > 0;
    });
}

const engagementCards = Array.from(document.querySelectorAll('[data-announcement-engagement]'));

if (engagementCards.length > 0) {
    const numberFormat = new Intl.NumberFormat('pt-BR');
    const percentageFormat = new Intl.NumberFormat('pt-BR', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    const timeFormat = new Intl.DateTimeFormat('pt-BR', { hour: '2-digit', minute: '2-digit' });

    const updateEngagement = async (card) => {
        const status = card.querySelector('[data-engagement-status]');

        try {
            const response = await fetch(card.dataset.engagementUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
            });

            if (!response.ok) throw new Error(`HTTP ${response.status}`);

            const metrics = await response.json();
            if (!Number.isSafeInteger(metrics.reads)
                || !Number.isSafeInteger(metrics.recipients)
                || metrics.reads < 0
                || metrics.recipients < 0
                || metrics.reads > metrics.recipients
                || (metrics.recipients > 0 && !Number.isFinite(metrics.percentage))
                || (metrics.recipients === 0 && metrics.percentage !== null)) {
                throw new Error('Resposta de engajamento inválida');
            }

            const summary = card.querySelector('[data-engagement-summary]');
            const progress = card.querySelector('[data-engagement-progress]');
            const bar = card.querySelector('[data-engagement-bar]');

            if (metrics.recipients === 0) {
                summary.textContent = 'Nenhum responsável ativo e autorizado no público deste comunicado.';
                progress.hidden = true;
            } else {
                const percentage = Math.min(100, Math.max(0, metrics.percentage));
                summary.textContent = `Responsáveis que confirmaram a leitura: ${numberFormat.format(metrics.reads)} de ${numberFormat.format(metrics.recipients)} (${percentageFormat.format(percentage)}%).`;
                progress.hidden = false;
                progress.setAttribute('aria-valuenow', percentage.toFixed(1));
                bar.style.width = `${percentage}%`;
            }

            status.textContent = `Atualizado às ${timeFormat.format(new Date())}.`;
        } catch (error) {
            console.error('Não foi possível atualizar o engajamento do comunicado.', error);
            status.textContent = 'Não foi possível atualizar agora. Tente recarregar a página.';
        }
    };

    window.setInterval(() => {
        engagementCards.forEach((card) => updateEngagement(card));
    }, 30000);
}
