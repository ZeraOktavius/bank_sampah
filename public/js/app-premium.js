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

    // Show/hide password without changing the value typed by the user.
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const field = button.closest('.password-field');
            const input = field?.querySelector('[data-password-input]');
            if (!input) return;

            const isVisible = input.type === 'text';
            input.type = isVisible ? 'password' : 'text';
            button.setAttribute('aria-pressed', String(!isVisible));
            button.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
            button.innerHTML = isVisible
                ? '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>'
                : '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 3 18 18M10.6 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.8M6.2 6.3C3.5 8.1 2 12 2 12s3.6 7 10 7c1 0 1.9-.2 2.7-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>';
        });
    });

    // Accessible e-wallet modal.
    document.querySelectorAll('[data-open-modal]').forEach((button) => {
        button.addEventListener('click', () => {
            const modal = document.getElementById(button.dataset.openModal);
            if (modal?.showModal) modal.showModal();
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((button) => {
        button.addEventListener('click', () => button.closest('dialog')?.close());
    });

    document.querySelectorAll('dialog[data-open-on-load]').forEach((modal) => {
        if (modal.showModal) modal.showModal();
    });

    document.querySelectorAll('.wallet-modal').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) modal.close();
        });
    });

    document.querySelectorAll('[data-wallet-form]').forEach((form) => {
        const provider = form.querySelector('[data-wallet-provider]');
        const logo = form.querySelector('[data-wallet-logo]');
        const walletName = form.querySelector('[data-wallet-name]');
        const amount = form.querySelector('[data-wallet-amount]');
        const pointsOutput = form.querySelector('[data-wallet-points]');
        const cashOutput = form.querySelector('[data-wallet-cash]');
        const warning = form.querySelector('[data-wallet-insufficient]');
        const submit = form.querySelector('[data-wallet-submit]');
        const balance = Number(form.dataset.walletBalance || 0);
        const formatCurrency = (value) => new Intl.NumberFormat('id-ID', {
            style: 'currency', currency: 'IDR', maximumFractionDigits: 0
        }).format(value);

        const updateProvider = () => {
            const option = provider?.selectedOptions?.[0];
            if (!option) return;
            if (logo && option.dataset.logo) logo.src = option.dataset.logo;
            if (logo) logo.alt = `Logo ${option.textContent.trim()}`;
            if (walletName) walletName.textContent = option.textContent.trim();
        };

        const updateAmount = () => {
            const option = amount?.selectedOptions?.[0];
            if (!option) return;
            const cash = Number(option.value || 0);
            const points = Number(option.dataset.points || (cash / 10));
            const enough = balance >= points;

            if (pointsOutput) pointsOutput.textContent = `${formatNumber(points)} poin`;
            if (cashOutput) cashOutput.textContent = formatCurrency(cash);
            if (warning) warning.hidden = enough;
            if (submit) submit.disabled = !enough;
        };

        provider?.addEventListener('change', updateProvider);
        amount?.addEventListener('change', updateAmount);
        updateProvider();
        updateAmount();

        form.addEventListener('submit', (event) => {
            const option = amount?.selectedOptions?.[0];
            const points = Number(option?.dataset.points || 0);
            if (points > balance) {
                event.preventDefault();
                if (warning) warning.hidden = false;
                return;
            }
            if (submit) {
                submit.disabled = true;
                submit.textContent = 'Mengirim pengajuan...';
            }
        });
    });
})();
