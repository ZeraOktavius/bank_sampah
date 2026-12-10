(() => {
    const body = document.body;
    const toggle = document.querySelector('[data-sidebar-toggle]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const closeSidebar = () => body.classList.remove('sidebar-open');
    toggle?.addEventListener('click', () => body.classList.toggle('sidebar-open'));
    backdrop?.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSidebar();
    });
    document.querySelectorAll('.side-link').forEach((link) => link.addEventListener('click', closeSidebar));

    const dateNode = document.querySelector('[data-live-date]');
    if (dateNode) {
        dateNode.textContent = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        }).format(new Date());
    }

    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const table = document.getElementById(input.dataset.tableSearch);
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tbody tr[data-search-row]'));
        const empty = table.querySelector('[data-search-empty]');
        input.addEventListener('input', () => {
            const term = input.value.trim().toLocaleLowerCase('id-ID');
            let visible = 0;
            rows.forEach((row) => {
                const match = row.textContent.toLocaleLowerCase('id-ID').includes(term);
                row.hidden = !match;
                if (match) visible++;
            });
            if (empty) empty.hidden = visible !== 0;
        });
    });

    const typeSelect = document.querySelector('[data-waste-type-select]');
    const weightInput = document.querySelector('[data-weight-input]');
    const pointOutput = document.querySelector('[data-points-preview]');
    const rateOutput = document.querySelector('[data-rate-preview]');
    const formatNumber = (value) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
    const updatePoints = () => {
        if (!typeSelect || !weightInput || !pointOutput) return;
        const selected = typeSelect.options[typeSelect.selectedIndex];
        const rate = Number(selected?.dataset.pointsPerKg || 0);
        const weight = Number(weightInput.value || 0);
        const points = Math.floor(Math.max(0, weight) * Math.max(0, rate));
        pointOutput.textContent = formatNumber(points);
        if (rateOutput) rateOutput.textContent = rate ? `${formatNumber(rate)} poin/kg` : 'Pilih jenis sampah';
    };
    typeSelect?.addEventListener('change', updatePoints);
    weightInput?.addEventListener('input', updatePoints);
    updatePoints();

    document.querySelectorAll('[data-reward-form]').forEach((form) => {
        const quantity = form.querySelector('[data-reward-quantity]');
        const total = form.querySelector('[data-reward-total]');
        const required = Number(form.dataset.pointsRequired || 0);
        const updateTotal = () => {
            if (!quantity || !total) return;
            const count = Math.max(1, Number(quantity.value || 1));
            total.textContent = `${formatNumber(required * count)} poin`;
        };
        quantity?.addEventListener('input', updateTotal);
        updateTotal();
    });

    document.querySelectorAll('[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirm || 'Lanjutkan tindakan ini?';
            if (!window.confirm(message)) event.preventDefault();
        });
    });
})();
