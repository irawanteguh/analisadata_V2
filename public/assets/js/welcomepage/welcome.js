(() => {
    const root = document.querySelector('.wp');
    if (!root) {
        return;
    }
    const date = root.querySelector('.wp-date');
    const now = new Date();
    date.dateTime = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
    date.textContent = new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(now);
    const grid = root.querySelector('.wp-module-grid');
    const empty = root.querySelector('.wp-empty');
    const search = root.querySelector('.wp-search');
    const input = search.querySelector('input');
    const seen = new Set();
    const modules = [];
    for (const link of document.querySelectorAll('#kt_aside_menu a.menu-link[href]')) {
        const url = new URL(link.href, location.href);
        const name = link.querySelector('.menu-title')?.textContent.trim();
        if (!name || url.origin !== location.origin || seen.has(url.pathname) || url.pathname.replace(/\/$/, '') === location.pathname.replace(/\/$/, '')) {
            continue;
        }
        seen.add(url.pathname);
        modules.push({ name, href: url.href, icon: link.querySelector('.menu-icon i')?.className || '' });
    }
    function render() {
        const term = input.value.trim().toLocaleLowerCase('id-ID');
        const matches = modules.filter(item => item.name.toLocaleLowerCase('id-ID').includes(term));
        grid.replaceChildren();
        for (const item of matches.slice(0, term ? 24 : 6)) {
            const link = document.createElement('a');
            link.className = 'wp-module';
            link.href = item.href;
            const symbol = document.createElement('span');
            symbol.className = 'wp-module-symbol';
            symbol.setAttribute('aria-hidden', 'true');
            const icon = document.createElement('i');
            icon.className = /^[a-zA-Z0-9_ -]+$/.test(item.icon) ? item.icon : 'bi bi-grid';
            symbol.append(icon);
            const name = document.createElement('span');
            name.className = 'wp-module-name';
            name.textContent = item.name;
            const arrow = document.createElement('i');
            arrow.className = 'bi bi-arrow-up-right wp-module-arrow';
            arrow.setAttribute('aria-hidden', 'true');
            link.append(symbol, name, arrow);
            grid.append(link);
        }
        empty.hidden = matches.length > 0;
        if (modules.length && !matches.length) {
            empty.textContent = 'Modul tidak ditemukan. Coba kata kunci lain.';
        }
    }
    search.hidden = modules.length === 0;
    input.addEventListener('input', render);
    render();
})();
