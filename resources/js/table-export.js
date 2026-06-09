window.luminaryExportTable = function luminaryExportTable(tableId, filename = 'luminary-export.csv') {
    const table = document.getElementById(tableId);

    if (!table) {
        return;
    }

    const rows = Array.from(table.querySelectorAll('tr'));
    const csv = rows.map((row) => {
        const cells = Array.from(row.querySelectorAll('th, td'));

        return cells.map((cell) => {
            const text = cell.textContent.replace(/\s+/g, ' ').trim();

            return `"${text.replace(/"/g, '""')}"`;
        }).join(',');
    }).join('\n');

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');

    link.href = url;
    link.download = filename;
    link.click();
    URL.revokeObjectURL(url);
};
