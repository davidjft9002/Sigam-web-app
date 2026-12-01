<x-layouts.app :title="'Reporte de stock minimo'">
    <div class="flex flex-col gap-4">
        <div>
            <flux:heading size="xl">Materiales bajo el stock minimo</flux:heading>
            <flux:text>Generado el {{ now()->format('d/m/Y h:i a') }}</flux:text>
        </div>

        <table id="t-stock" class="data-table display nowrap" width="100%">
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Unidad</th>
                    <th>Stock actual</th>
                    <th>Stock minimo</th>
                    <th>Cantidad faltante</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($materiales as $material)
                    <tr>
                        <td>{{ $material->nombre_material }}</td>
                        <td>{{ $material->unidad_medida }}</td>
                        <td>{{ $material->stock_actual }}</td>
                        <td>{{ $material->stock_minimo }}</td>
                        <td>{{ $material->cantidad_faltante }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>