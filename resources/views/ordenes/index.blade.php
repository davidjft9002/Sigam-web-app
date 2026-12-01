<x-layouts.app :title="'Ordenes de produccion'">
    <div class="flex flex-col gap-4">

        <div class="flex items-center justify-between">
            <flux:heading size="xl">Ordenes de produccion</flux:heading>
            <flux:button variant="primary" icon="plus" :href="route('ordenes.create')">
                Nueva orden
            </flux:button>
        </div>

        @if (session('exito'))
            <div class="rounded-lg border border-green-300 bg-green-50 p-3 text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-300">
                {{ session('exito') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg border border-red-300 bg-red-50 p-3 text-red-800 dark:border-red-700 dark:bg-red-900/30 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <table id="t-ordenes" class="data-table display text-sm" width="100%">
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Operario</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Estado</th>
                        <th class="no-exportar">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ordenes as $orden)
                        @php $persona = $orden->pedido?->cotizacion?->cliente?->persona; @endphp
                        <tr>
                            <td class="font-medium">#{{ $orden->id_orden_produccion }}</td>
                            <td>#{{ $orden->id_pedido }}</td>
                            <td>{{ $persona?->nombres }} {{ $persona?->apellidos }}</td>
                            <td>{{ $orden->usuario?->nombre_usuario }}</td>
                            <td>{{ $orden->fecha_inicio?->format('d/m/Y') ?? '-' }}</td>
                            <td>{{ $orden->fecha_fin?->format('d/m/Y') ?? '-' }}</td>
                            <td>
                                <flux:badge size="sm" :color="$orden->estado_orden == 'Finalizada' ? 'green' : ($orden->estado_orden == 'En proceso' ? 'blue' : 'zinc')">
                                    {{ $orden->estado_orden }}
                                </flux:badge>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('ordenes.edit', $orden)" title="Editar" />

                                    <form action="{{ route('ordenes.destroy', $orden) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta orden?')">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button size="sm" variant="danger" icon="trash" type="submit" title="Eliminar" />
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
    </div>
</x-layouts.app>