// Excel SpreadsheetML workbook with one worksheet for each supplied dataset.
window.AppExcel = {
    download(sheets, fileName, period) {
        const escape = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&apos;' }[char]));
        const now = new Date();
        const downloaded = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', dateStyle: 'full', timeStyle: 'medium' }).format(now) + ' WIB';
        const used = new Set();
        const worksheets = sheets.map((sheet, index) => {
            const base = String(sheet.name || 'Sheet ' + (index + 1)).replace(/[\\/?:*\[\]]/g, ' ').slice(0, 31);
            let name = base;
            let suffix = 1;
            while (used.has(name.toLowerCase())) {
                name = base.slice(0, 26) + ' (' + suffix++ + ')';
            }
            used.add(name.toLowerCase());
            const rows = [['Tanggal dan jam download', downloaded], ['Periode', period], [], ...sheet.rows];
            const content = rows.map(row => '<Row>' + row.map(value => {
                const numeric = typeof value === 'number' && Number.isFinite(value);
                return '<Cell><Data ss:Type="' + (numeric ? 'Number' : 'String') + '">' + escape(value) + '</Data></Cell>';
            }).join('') + '</Row>').join('');
            return '<Worksheet ss:Name="' + escape(name) + '"><Table>' + content + '</Table></Worksheet>';
        }).join('');
        const xml = '<?xml version="1.0"?><?mso-application progid="Excel.Sheet"?><Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">' + worksheets + '</Workbook>';
        const url = URL.createObjectURL(new Blob([xml], { type: 'application/vnd.ms-excel;charset=utf-8' }));
        const link = document.createElement('a');
        link.href = url;
        link.download = String(fileName).replace(/[^a-z0-9_-]/gi, '_') + '_' + period + '.xls';
        document.body.append(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }
};
