<x-layouts.app :title="'Reporte de carga por operario'">
    <div class="flex flex-col gap-4">
        <div>
            <flux:heading size="xl">Carga de trabajo por operario</flux:heading>
            <flux:text>Generado el {{ now()->format('d/m/Y h:i a') }}</flux:text>
        </div>

        <table id="t-operarios" class="data-table display nowrap" width="100%">
            <thead>
                <tr>
                    <th>Operario</th>
                    <th>Total ordenes</th>
                    <th>Pendientes</th>
                    <th>En proceso</th>
                    <th>Finalizadas</th>
                    <th>Promedio dias de fabricacion</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($operarios as $operario)
                    <tr>
                        <td>{{ $operario->operario }}</td>
                        <td>{{ $operario->total_ordenes }}</td>
                        <td>{{ $operario->pendientes }}</td>
                        <td>{{ $operario->en_proceso }}</td>
                        <td>{{ $operario->finalizadas }}</td>
                        <td>{{ $operario->promedio_dias_fabricacion ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>