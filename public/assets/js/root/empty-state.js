(() => {
    for (const root of document.querySelectorAll('[data-empty-state-scope]')) {
        const updates = [];
        function canShowState() {
            const status = root.dataset.loadState;
            return status === 'loading' || status === 'ready' || (!root.dataset.rowsUrl && !status);
        }
        function createState() {
            const state = document.createElement('div');
            state.className = 'app-empty-state';
            state.setAttribute('role', 'status');
            const icon = document.createElement('i');
            icon.className = 'bi bi-bar-chart';
            icon.setAttribute('aria-hidden', 'true');
            const title = document.createElement('h4');
            const description = document.createElement('p');
            const spinner = document.createElement('span');
            spinner.className = 'app-loading-spinner';
            spinner.setAttribute('aria-hidden', 'true');
            spinner.hidden = true;
            state.append(spinner, icon, title, description);
            return state;
        }
        function updateState(state) {
            const loading = root.dataset.loadState === 'loading';
            state.querySelector('.app-loading-spinner').hidden = !loading;
            state.querySelector('i').hidden = loading;
            state.querySelector('h4').textContent = loading ? 'Sedang mengambil data' : root.dataset.emptyTitle || 'Belum ada data pada periode ini';
            state.querySelector('p').textContent = loading ? 'Mohon tunggu sebentar.' : root.dataset.emptyDescription || 'Ubah periode atau filter untuk melihat data yang tersedia.';
        }
        for (const chart of root.querySelectorAll('[data-empty-chart]')) {
            const state = createState();
            chart.after(state);
            const update = () => {
                updateState(state);
                state.hidden = !canShowState() || chart.childElementCount > 0 || chart.textContent.trim() !== '';
            };
            updates.push(update);
            new MutationObserver(update).observe(chart, { childList: true, subtree: true, characterData: true });
            update();
        }
        for (const body of root.querySelectorAll('tbody[data-empty-table]')) {
            const row = document.createElement('tr');
            row.dataset.emptyState = 'true';
            const cell = document.createElement('td');
            cell.colSpan = body.closest('table').querySelectorAll('thead tr:first-child th').length || 1;
            const state = createState();
            cell.append(state);
            row.append(cell);
            const update = () => {
                updateState(state);
                if (!canShowState()) {
                    row.remove();
                    return;
                }
                const hasRows = [...body.rows].some(item => item !== row);
                if (hasRows) {
                    row.remove();
                } else if (!row.isConnected) {
                    body.append(row);
                }
            };
            updates.push(update);
            new MutationObserver(update).observe(body, { childList: true });
            update();
        }
        new MutationObserver(() => {
            for (const update of updates) {
                update();
            }
        }).observe(root, { attributeFilter: ['data-load-state'] });
    }
})();
