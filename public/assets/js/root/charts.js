(() => {
    const palette = ['#087e82', '#65aaa0', '#99c8bb', '#537fa2', '#bba967', '#8d9eb8', '#b58e99', '#80b4c5'];
    const number = value => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value);
    function base(type, config) {
        return {
            chart: { type, height: config.height ?? 330, fontFamily: 'inherit', foreColor: '#7e8299', toolbar: { show: false }, animations: { enabled: !matchMedia('(prefers-reduced-motion: reduce)').matches }, parentHeightOffset: 0 },
            colors: config.colors ?? palette,
            noData: { text: config.emptyText ?? 'Belum ada data pada periode ini' },
            tooltip: { y: { formatter: value => number(value) + (config.unit ? ' ' + config.unit : '') } }
        };
    }
    function mount(target, options, config) {
        const element = typeof target === 'string' ? document.querySelector(target) : target;
        if (!element) {
            throw new Error('Container grafik tidak ditemukan.');
        }
        if (typeof window.ApexCharts !== 'function') {
            throw new Error('Library grafik belum tersedia.');
        }
        element.setAttribute('role', 'img');
        element.setAttribute('aria-label', config.ariaLabel ?? 'Grafik data');
        const chart = new window.ApexCharts(element, options);
        chart.render().catch(() => {
            element.textContent = 'Grafik belum dapat ditampilkan.';
        });
        return chart;
    }
    function area(target, config = {}) {
        const values = (config.values ?? []).map(value => {
            if (value === null || value === undefined) {
                return null;
            }
            const parsed = Number(value);
            return Number.isFinite(parsed) ? parsed : null;
        });
        const options = base('area', { ...config, height: config.height ?? 400 });
        options.series = [{ name: config.name ?? 'Jumlah', data: values }];
        options.colors = config.colors ?? [palette[0]];
        options.stroke = { curve: 'smooth', width: 3 };
        options.fill = { type: 'gradient', gradient: { shadeIntensity: 0, opacityFrom: 0.3, opacityTo: 0.03, stops: [0, 100] } };
        options.dataLabels = { enabled: config.dataLabels !== false, formatter: value => number(value), offsetY: -8, style: { fontSize: '10px', fontWeight: 600, colors: ['#087e82'] }, background: { enabled: true, foreColor: '#ffffff', borderRadius: 2, padding: 3, opacity: 1, borderWidth: 0 }, dropShadow: { enabled: false } };
        options.markers = { size: 3, hover: { size: 6 } };
        options.xaxis = { categories: config.categories ?? [], axisBorder: { show: false }, axisTicks: { show: false } };
        const valid = values.filter(value => value !== null);
        const lowest = valid.length ? Math.min(...valid) : 0;
        const highest = valid.length ? Math.max(...valid) : 1;
        const padding = highest === lowest ? Math.max(Math.abs(highest) * 0.1, 1) : 0;
        options.yaxis = { min: config.min ?? lowest - Math.max(Math.abs(lowest) * 0.1, padding), max: config.max ?? highest + Math.max(Math.abs(highest) * 0.1, padding), forceNiceScale: false, labels: { formatter: value => number(value) } };
        options.grid = { borderColor: '#e5eeec', strokeDashArray: 4, padding: { top: 10, right: 24, left: 12 } };
        if (config.average !== false && valid.length) {
            const average = valid.reduce((sum, value) => sum + value, 0) / valid.length;
            options.annotations = { yaxis: [{ y: average, borderColor: '#dc3545', borderWidth: 3, strokeDashArray: 5, label: { position: 'right', offsetY: -12, borderColor: '#dc3545', text: (config.averageLabel ?? 'Rata-rata') + ': ' + number(average), style: { background: '#dc3545', color: '#ffffff', fontSize: '10px', fontWeight: 600 } } }] };
        }
        options.legend = { show: false };
        return mount(target, options, config);
    }
    function donut(target, config = {}) {
        const values = (config.values ?? []).map(value => {
            const parsed = Number(value);
            return Number.isFinite(parsed) && parsed >= 0 ? parsed : 0;
        });
        const total = values.reduce((sum, value) => sum + value, 0);
        const options = base('donut', config);
        options.series = values;
        options.labels = config.labels ?? [];
        options.stroke = { width: 2, colors: ['#ffffff'] };
        options.legend = { show: false };
        options.plotOptions = { pie: { donut: { size: '68%', labels: { show: true, name: { show: true }, value: { formatter: value => number(Number(value)) }, total: { show: true, showAlways: true, label: config.totalLabel ?? 'Total', formatter: () => number(total) } } } } };
        options.dataLabels = { enabled: config.dataLabels !== false, formatter: value => number(value) + '%', style: { fontSize: '10px', fontWeight: 600, colors: ['#ffffff'] }, dropShadow: { enabled: false } };
        const element = typeof target === 'string' ? document.querySelector(target) : target;
        if (!element) {
            throw new Error('Container grafik tidak ditemukan.');
        }
        const layout = document.createElement('div');
        layout.className = 'app-donut-layout';
        const plot = document.createElement('div');
        plot.className = 'app-donut-plot';
        const legend = document.createElement('ul');
        legend.className = 'app-donut-legend';
        legend.setAttribute('aria-label', 'Rincian komposisi');
        const colors = options.colors;
        values.forEach((value, index) => {
            const item = document.createElement('li');
            const marker = document.createElement('span');
            marker.className = 'app-donut-marker';
            marker.style.backgroundColor = colors[index % colors.length];
            marker.setAttribute('aria-hidden', 'true');
            const label = document.createElement('span');
            label.className = 'app-donut-label';
            label.textContent = String(options.labels[index] ?? 'Tidak tersedia');
            const figures = document.createElement('span');
            figures.className = 'app-donut-figures';
            const count = document.createElement('strong');
            count.textContent = number(value);
            const percent = document.createElement('small');
            percent.textContent = number(total ? value / total * 100 : 0) + '%';
            figures.append(count, percent);
            item.append(marker, label, figures);
            legend.append(item);
        });
        layout.append(plot, legend);
        element.replaceChildren(layout);
        return mount(plot, options, config);
    }
    window.AppCharts = Object.freeze({ area, donut });
})();
