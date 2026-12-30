(() => {
    const root = document.querySelector('.dashboard-layout[data-rows-url]');
    if (!root || !window.AppAggregate) {
        return;
    }
    const status = root.querySelector('#dashboard-data-status');
    const retry = root.querySelector('#dashboard-retry');
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const format = value => new Intl.NumberFormat('id-ID').format(value);
    const yes = (row, field) => Number(row[field]) === 1;
    const igd = row => yes(row, 'IS_IGD');
    const rj = row => yes(row, 'IS_RJ');
    const ri = row => row.DATASET === 'RI';
    const mcu = row => yes(row, 'IS_MCU');
    const nonexe = row => rj(row) && !yes(row, 'IS_EXE_TRX');
    const exe = row => rj(row) && yes(row, 'IS_EXE_TRX');
    const configs = [];
    const add = (name, where, fields, chart = false) => configs.push({ name, where, fields, chart });
    add('grafikkunjunganigd', igd, [], true);
    add('grafikkunjunganrjall', rj, [], true);
    add('grafikkunjunganrjnonexecutive', row => rj(row) && !yes(row, 'IS_EXE_REG'), [], true);
    add('grafikkunjunganexecutive', row => rj(row) && yes(row, 'IS_EXE_REG'), [], true);
    add('grafikkunjunganmcu', mcu, [], true);
    add('grafikkunjunganri', ri, [], true);
    add('grafikkunjunganigdprovider', igd, ['REKANAN_ID', 'PROVIDER'], true);
    add('grafikkunjunganrjprovider', rj, ['REKANAN_ID', 'PROVIDER'], true);
    add('grafikkunjunganriprovider', ri, ['REKANAN_ID', 'PROVIDER'], true);
    add('datadokterigd', igd, ['DOKTER_ID', 'NAMADOKTER', 'KOLEGIUM']);
    add('dataigdprovider', igd, ['REKANAN_ID', 'PROVIDER']);
    for (const [suffix, where] of [['', rj], ['nonexecutive', nonexe], ['executive', exe]]) {
        add('datapoliklinik' + suffix, where, ['POLI_ID', 'POLIKLINIK']);
        add('datadokter' + suffix, where, ['DOKTER_ID', 'NAMADOKTER', 'KOLEGIUM']);
        add('dataprovider' + suffix, where, ['REKANAN_ID', 'PROVIDER']);
    }
    add('datapoliklinikpatientdisability', row => rj(row) && yes(row, 'IS_DISABILITY') && Number(row.DISABILITY_ROW) === 1, ['POLI_ID', 'POLIKLINIK']);
    add('datapaketmcu', mcu, ['NAMAPAKET']);
    add('dataprovidermcu', mcu, ['REKANAN_ID', 'PROVIDER']);
    add('dataridokter', ri, ['DOKTER_ID', 'NAMADOKTER', 'KOLEGIUM']);
    add('datariprovider', ri, ['REKANAN_ID', 'PROVIDER']);
    let cancel = null;
    let currentYear = Number(document.getElementById('dashboard-year')?.value);

    function dataState(state, text) {
        root.dataset.loadState = state;
        root.setAttribute('aria-busy', String(state === 'loading'));
        status.textContent = state === 'error' ? text : '';
        status.hidden = state !== 'error';
        retry.hidden = state !== 'error';
        document.dispatchEvent(new CustomEvent('dashboard:data-state', { detail: { state } }));
    }
    function textCell(row, text, numeric = false) {
        const cell = document.createElement('td');
        cell.textContent = numeric ? format(text) : text;
        if (numeric) {
            cell.className = 'text-end';
        }
        row.append(cell);
    }
    function pivot(config) {
        const groups = new Map();
        for (const item of config.aggregate.result()) {
            const dimensions = config.fields.map(field => item[field]);
            const key = JSON.stringify(dimensions);
            if (!groups.has(key)) {
                groups.set(key, { dimensions, months: Array(12).fill(0), total: 0 });
            }
            const group = groups.get(key);
            group.months[Number(item.BULAN) - 1] += item.count;
            group.total += item.count;
        }
        return [...groups.values()].sort((a, b) => {
            const label = entry => String(entry.dimensions[1] ?? entry.dimensions[0] ?? '');
            if (config.name === 'datapaketmcu') {
                const compare = Number(label(a) === 'NON PAKET') - Number(label(b) === 'NON PAKET');
                if (compare) {
                    return compare;
                }
            }
            return label(a).localeCompare(label(b), 'id');
        });
    }
    const tables = new Map();
    function destroyTables() {
        for (const table of tables.values()) {
            table.destroy();
        }
        tables.clear();
    }
    function renderTable(config, groups) {
        const body = document.getElementById('result' + config.name);
        if (!body) {
            return;
        }
        body.replaceChildren();
        const foot = document.getElementById('footer' + config.name);
        foot?.replaceChildren();
        const columns = body.closest('table').querySelectorAll('thead tr:first-child th').length;
        const labelCount = Math.max(1, columns - 14);
        const fragment = document.createDocumentFragment();
        const totals = Array(12).fill(0);
        groups.forEach((group, index) => {
            const row = document.createElement('tr');
            textCell(row, index + 1, true);
            const labels = config.fields.map((field, i) => ({ field, value: group.dimensions[i] })).filter(item => !['POLI_ID', 'DOKTER_ID', 'REKANAN_ID'].includes(item.field));
            for (let i = 0; i < labelCount; i++) {
                textCell(row, labels[i]?.value || 'Tidak tersedia');
            }
            group.months.forEach((value, month) => {
                textCell(row, value, true);
                totals[month] += value;
            });
            textCell(row, group.total, true);
            fragment.append(row);
        });
        body.append(fragment);
        if (groups.length && foot) {
            const row = document.createElement('tr');
            const label = document.createElement('th');
            label.colSpan = labelCount + 1;
            label.textContent = 'TOTAL';
            row.append(label);
            totals.forEach(value => textCell(row, value, true));
            textCell(row, totals.reduce((sum, value) => sum + value, 0), true);
            foot.append(row);
        }
        if (groups.length) {
            const table = window.initDataTable(body.closest('table'));
            if (table) {
                tables.set(config.name, table);
            }
        }
    }
    const charts = new Map();
    function destroyCharts() {
        for (const chart of charts.values()) {
            chart.destroy();
        }
        charts.clear();
    }
    function renderChart(config, groups) {
        const target = document.getElementById(config.name);
        if (!target || !groups.some(group => group.total > 0)) {
            target?.replaceChildren();
            return;
        }
        if (config.fields.length > 0) {
            const ordered = [...groups].sort((a, b) => b.total - a.total);
            charts.set(config.name, window.AppCharts.donut(target, { values: ordered.map(group => group.total), labels: ordered.map(group => String(group.dimensions[1] || 'Tidak tersedia')), unit: 'kunjungan', totalLabel: 'Total kunjungan', ariaLabel: 'Komposisi kunjungan berdasarkan provider tahun ' + currentYear }));
        } else {
            charts.set(config.name, window.AppCharts.area(target, { values: groups[0].months, categories: months, name: 'Kunjungan', unit: 'kunjungan', average: root.dataset.loadState === 'ready', averageLabel: 'Rata-rata 12 bulan', ariaLabel: 'Kunjungan bulanan tahun ' + currentYear + ' dengan rata-rata 12 bulan' }));
        }
    }
    function render() {
        destroyCharts();
        for (const config of configs) {
            const groups = pivot(config);
            if (config.chart) {
                renderChart(config, groups);
            } else {
                renderTable(config, groups);
            }
        }
    }
    async function load(year) {
        cancel?.abort();
        cancel = new AbortController();
        const signal = cancel.signal;
        currentYear = year;
        for (const config of configs) {
            config.aggregate = window.AppAggregate.create({ groupBy: [...config.fields, 'BULAN'], where: config.where });
        }
        destroyCharts();
        destroyTables();
        root.querySelectorAll('[data-empty-chart], tbody[data-empty-table], tfoot').forEach(node => node.replaceChildren());
        dataState('loading', 'Memuat data kunjungan tahun ' + year + '…');
        try {
            let totalRows = 0;
            for (const dataset of ['IGD', 'RI', 'RJ']) {
                const url = new URL(root.dataset.rowsUrl, location.href);
                url.search = new URLSearchParams({ year, dataset });
                const response = await fetch(url, { signal, credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' } });
                if (!response.ok) {
                    throw new Error('Data ' + dataset + ' belum dapat dimuat (' + response.status + ').');
                }
                if (!response.body) {
                    throw new Error('Aliran data tidak tersedia.');
                }
                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                let buffer = '';
                let completed = false;
                let count = 0;
                function processLine(line) {
                    if (!line.trim()) {
                        return;
                    }
                    const data = JSON.parse(line);
                    if (data.error) {
                        throw new Error(data.error);
                    }
                    if (data.done) {
                        if (Number(data.year) !== year || data.dataset !== dataset || data.count !== count) {
                            throw new Error('Aliran data tidak lengkap.');
                        }
                        completed = true;
                        return;
                    }
                    if (!data.row || completed) {
                        throw new Error('Format row tidak sesuai.');
                    }
                    const row = Object.fromEntries(Object.entries(data.row).map(([key, value]) => [key.toUpperCase(), value]));
                    configs.forEach(config => config.aggregate.add([row]));
                    count++;
                }
                try {
                    while (true) {
                        const chunk = await reader.read();
                        buffer += decoder.decode(chunk.value, { stream: !chunk.done });
                        let newline;
                        while ((newline = buffer.indexOf('\n')) !== -1) {
                            processLine(buffer.slice(0, newline));
                            buffer = buffer.slice(newline + 1);
                        }
                        if (signal.aborted) {
                            return;
                        }
                        if (chunk.done) {
                            break;
                        }
                    }
                    if (buffer.trim()) {
                        processLine(buffer);
                    }
                    if (!completed) {
                        throw new Error('Pengambilan data ' + dataset + ' terputus. Silakan coba lagi.');
                    }
                } finally {
                    await reader.cancel().catch(() => {});
                    reader.releaseLock();
                }
                totalRows += count;
            }
            dataState('ready', '');
            render();
        } catch (error) {
            if (signal.aborted) {
                return;
            }
            configs.forEach(config => config.aggregate.clear());
            destroyCharts();
            root.querySelectorAll('[data-empty-chart], tbody[data-empty-table], tfoot').forEach(node => node.replaceChildren());
            dataState('error', error.message + ' Tidak ada ringkasan parsial yang ditampilkan.');
        }
    }
    document.addEventListener('dashboard:period-change', event => {
        const year = Number(event.detail.year);
        if (Number.isInteger(year)) {
            load(year);
        }
    });
    root.addEventListener('click', event => {
        const link = event.target.closest('a.menu-link[id]');
        if (!link || !link.querySelector('.bi-file-earmark-excel')) {
            return;
        }
        event.preventDefault();
        if (root.dataset.loadState !== 'ready') {
            window.alert('Tunggu sampai seluruh data selesai dimuat.');
            return;
        }
        const card = link.closest('.card');
        const sheets = [];
        for (const pane of card.querySelectorAll('.tab-pane')) {
            const tab = document.getElementById(pane.getAttribute('aria-labelledby'));
            const name = tab?.textContent.trim() || pane.id;
            for (const config of configs) {
                const target = document.getElementById(config.chart ? config.name : 'result' + config.name);
                if (!target || !pane.contains(target)) {
                    continue;
                }
                const fields = config.fields.filter(field => !['POLI_ID', 'DOKTER_ID', 'REKANAN_ID'].includes(field));
                const rows = [['#', ...(fields.length ? fields : ['Keterangan']), ...months, 'Total']];
                const groups = pivot(config);
                groups.forEach((group, index) => {
                    const labels = config.fields.map((field, i) => ({ field, value: group.dimensions[i] })).filter(item => fields.includes(item.field)).map(item => item.value);
                    rows.push([index + 1, ...(labels.length ? labels : ['Kunjungan']), ...group.months, group.total]);
                });
                rows.push(['TOTAL', ...Array(Math.max(fields.length, 1) - 1).fill(''), ...months.map((_, month) => groups.reduce((sum, group) => sum + group.months[month], 0)), groups.reduce((sum, group) => sum + group.total, 0)]);
                sheets.push({ name: name + (sheets.some(sheet => sheet.name === name) ? ' ' + config.name : ''), rows });
            }
        }
        if (sheets.length) {
            window.AppExcel.download(sheets, card.querySelector('.card-label')?.textContent.trim() || 'Dashboard', currentYear);
        }
    });
    retry.addEventListener('click', () => load(currentYear));
    root.addEventListener('shown.bs.tab', () => window.dispatchEvent(new Event('resize')));
    window.addEventListener('pagehide', () => {
        cancel?.abort();
        destroyCharts();
    });
    if (Number.isInteger(currentYear)) {
        load(currentYear);
    }
})();
