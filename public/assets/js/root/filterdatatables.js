// Shared pagination adapted from Infinite's initDataTable helper.
window.initDataTable = function (element, searchSelector = null, pageLength = 10, options = {}) {
    if (!window.jQuery || !jQuery.fn.DataTable) {
        return null;
    }
    const table = jQuery(element);
    if (!table.length) {
        return null;
    }
    const api = table.DataTable({
        responsive: false,
        autoWidth: false,
        ordering: false,
        searching: false,
        pageLength,
        lengthMenu: [10, 25, 50, 100],
        pagingType: 'simple_numbers',
        dom: "<'app-datatable-scroll'tr><'app-table-footer'<'app-table-meta'li>p>",
        language: {
            lengthMenu: '_MENU_',
            info: 'Showing _START_ to _END_ of _TOTAL_ records',
            infoEmpty: 'Showing 0 to 0 of 0 records',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        },
        ...options
    });
    const pageSize = jQuery(api.table().container()).find('.dataTables_length select');
    pageSize.attr('aria-label', 'Jumlah baris per halaman');
    if (jQuery.fn.select2) {
        pageSize.select2({ minimumResultsForSearch: Infinity, width: '74px', dropdownParent: jQuery(document.body) });
        table.one('destroy.dt.pageSize', () => {
            if (pageSize.hasClass('select2-hidden-accessible')) {
                pageSize.select2('destroy');
            }
        });
    }
    return api;
};
