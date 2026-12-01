<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $title ?? 'Laravel' }}</title>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />


{{-- DataTables: librerias (una sola vez para todo el sistema) --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

{{-- DataTables: activa todas las tablas con class="data-table" --}}
<script data-navigate-once>
    document.addEventListener('livewire:navigated', function () {
        if (! window.jQuery || $('.data-table').length === 0) {
            return;
        }

        var titulo = $('[data-flux-heading]').first().text().trim();

        $('.data-table').DataTable({
            dom: 'Bfrtip',
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.11.3/i18n/es_es.json'
            },
            pageLength: 50,
            columnDefs: [
                { targets: 'no-exportar', orderable: false }
            ],
        });
    });
</script>

{{-- DataTables: colores para el modo oscuro --}}
<style>
    .dataTables_wrapper,
    .dataTables_wrapper label,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        color: #e4e4e7 !important;
    }
    .dataTables_wrapper .dataTables_filter input {
        background: #18181b;
        color: #e4e4e7;
        border: 1px solid #3f3f46;
        border-radius: 6px;
        padding: 4px 8px;
    }
    table.dataTable tbody tr {
        background-color: transparent !important;
    }
    table.dataTable thead th,
    table.dataTable tbody td {
        border-color: #3f3f46 !important;
    }
    button.dt-button {
        background: #27272a !important;
        color: #e4e4e7 !important;
        border: 1px solid #3f3f46 !important;
        border-radius: 6px !important;
    }
    button.dt-button:hover,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: #f39220 !important;
        color: #0a0a0b !important;
        border: none !important;
    }
</style>

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
