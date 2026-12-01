<x-layouts.app :title="'Reporte de ventas por categoria'">
    <div class="flex flex-col gap-4">
        <div>
            <flux:heading size="xl">Ventas por categoria</flux:heading>
            <flux:text>Solo cotizaciones aprobadas · Generado el {{ now()->format('d/m/Y h:i a') }}</flux:text>
        </div>

        <table id="t-ventas" class="data-table display nowrap" width="100%">
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Cotizaciones aprobadas</th>
                    <th>Unidades vendidas</th>
                    <th>Valor vendido</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->categoria }}</td>
                        <td>{{ $categoria->cotizaciones_aprobadas }}</td>
                        <td>{{ $categoria->unidades_vendidas }}</td>
                        <td>$ {{ number_format($categoria->valor_vendido, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <flux:text>
            Total vendido: <strong>$ {{ number_format($categorias->sum('valor_vendido'), 0, ',', '.') }}</strong>
        </flux:text>
    </div>
</x-layouts.app>