$(document).ready(function () {

    if ($('#dshb-reports-table').length) {

        if (!$.fn.dataTable.isDataTable('#dshb-reports-table')) {

            const reportsTable = $('#dshb-reports-table').DataTable({
                
                // 🔑 CORRECCIÓN 1: Definir el DOM para incluir Botones (B) y Filtro (f)
                "dom": '<"row mb-3"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6 d-flex justify-content-end"f>>' +
                       '<"row"<"col-sm-12"tr>>' +
                       '<"row mt-3"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6 d-flex justify-content-end"p>>',
                
                // 🔑 CORRECCIÓN 2: Tus botones están bien definidos
                "buttons": [
                    {
                        extend: 'excelHtml5',
                        text: '<span class="material-symbols-outlined">description</span> Excel',
                        className: 'btn dshb-btn-export'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: '<span class="material-symbols-outlined">picture_as_pdf</span> PDF',
                        className: 'btn dshb-btn-export',
                        orientation: 'landscape',
                        pageSize: 'A4',
                        exportOptions: { columns: ':visible' },
                        customize: function (doc) {
                            doc.styles.tableHeader.alignment = 'left';
                            doc.defaultStyle.fontSize = 10;
                            doc.styles.tableHeader.fontSize = 11;
                            doc.content[1].table.widths =
                                Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                        }
                    },
                    {
                        extend: 'print',
                        text: '<span class="material-symbols-outlined">print</span> Imprimir',
                        className: 'btn dshb-btn-export'
                    }
                ],
                
                // --- El resto de tu configuración es correcta ---
                "language": {
                    sProcessing: "Procesando...",
                    sLengthMenu: "Mostrar _MENU_ registros",
                    sZeroRecords: "No se encontraron resultados",
                    sEmptyTable: "Ningún dato disponible en esta tabla",
                    sInfo: "Mostrando _START_ al _END_ de _TOTAL_ registros",
                    sInfoEmpty: "Mostrando 0 al 0 de 0 registros",
                    sInfoFiltered: "(filtrado de _MAX_ registros)",
                    sSearch: " Buscar:",
                    oPaginate: {
                        sFirst: "<",
                        sLast: ">",
                        sNext: "<span class='material-symbols-outlined'>chevron_right</span>",
                        sPrevious: "<span class='material-symbols-outlined'>chevron_left</span>"
                    }
                },
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "responsive": true,
                "autoWidth": false,
                "info": true,
                "pagingType": "simple_numbers",
                "pageLength": 6,
                "order": [[4, "desc"]],
                
                // 🔑 CORRECCIÓN 3: Eliminar el initComplete
                // "initComplete": function () { ... } 
                // (Ya no es necesario porque el DOM posiciona los botones)
            });
        }
    }
});