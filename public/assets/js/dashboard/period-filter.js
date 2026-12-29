(() => {
    const year = document.getElementById('dashboard-year');
    if (!year) {
        return;
    }
    function updatePeriod() {
        const value = Number(year.value);
        const latest = Number(year.options[0].value);
        if (!Number.isInteger(value) || value < 2015 || value > latest) {
            return;
        }
        document.dispatchEvent(new CustomEvent('dashboard:period-change', { detail: { year: value, dateStart: value + '-01-01', dateEnd: value + '-12-31' } }));
    }
    if (window.jQuery) {
        window.jQuery(year).on('change.dashboardPeriod', updatePeriod);
    } else {
        year.addEventListener('change', updatePeriod);
    }
})();
