function exportTableToExcel(tableID, filename = 'registros') {
    const table = document.getElementById(tableID);
    const clone = table.cloneNode(true);

    // Elimina columna de acciones si está presente
    const isAdmin = clone.querySelector('thead th:last-child')?.innerText === 'Acciones';
    if (isAdmin) {
        clone.querySelectorAll('thead th:last-child').forEach(th => th.remove());
        clone.querySelectorAll('tbody tr').forEach(tr => tr.removeChild(tr.lastElementChild));
    }

    const html = `
    <html xmlns:o='urn:schemas-microsoft-com:office:office'
          xmlns:x='urn:schemas-microsoft-com:office:excel'
          xmlns='http://www.w3.org/TR/REC-html40'>
    <head>
        <meta charset="UTF-8">
        <!--[if gte mso 9]>
        <xml>
            <x:ExcelWorkbook>
                <x:ExcelWorksheets>
                    <x:ExcelWorksheet>
                        <x:Name>Registros</x:Name>
                        <x:WorksheetOptions>
                            <x:DisplayGridlines/>
                        </x:WorksheetOptions>
                    </x:ExcelWorksheet>
                </x:ExcelWorksheets>
            </x:ExcelWorkbook>
        </xml>
        <![endif]-->
    </head>
    <body>
        ${clone.outerHTML}
    </body>
    </html>`;

    const blob = new Blob([html], { type: 'application/vnd.ms-excel' });
    const downloadLink = document.createElement('a');
    downloadLink.href = URL.createObjectURL(blob);

    // Fecha actual en YYYY-MM-DD
    const today = new Date().toISOString().split('T')[0];
    downloadLink.download = `${filename}_${today}.xls`;
    downloadLink.click();
}
