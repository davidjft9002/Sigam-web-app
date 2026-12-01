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

        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-100 dark:bg-zinc-900">
                    <tr>
                        <th class="p-3">Orden</th>
                        <th class="p-3">Pedido / Cliente</th>
                        <th class="p-3">Operario</th>
                        <th class="p-3">Inicio</th>
                        <th class="p-3">Fin</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ordenes as $orden)
                        @php $persona = $orden->pedido?->cotizacion?->cliente?->persona; @endphp
                        <tr class="border-t border-zinc-200 dark:border-zinc-700">
                            <td class="p-3 font-medium">#{{ $orden->id_orden_produccion }}</td>
                            <td class="p-3">
                                <div>Pedido #{{ $orden->id_pedido }}</div>
                                <div class="text-xs text-zinc-500">{{ $persona?->nombres }} {{ $persona?->apellidos }}</div>
                            </td>
                            <td class="p-3">{{ $orden->usuario?->nombre_usuario }}</td>
                            <td class="p-3">{{ $orden->fecha_inicio?->format('d/m/Y') ?? '-' }}</td>
                            <td class="p-3">{{ $orden->fecha_fin?->format('d/m/Y') ?? '-' }}</td>
                            <td class="p-3">
                                <flux:badge size="sm"
                                    :color="$orden->estado_orden == 'Finalizada' ? 'green' : ($orden->estado_orden == 'En proceso' ? 'blue' : 'zinc')">
                                    {{ $orden->estado_orden }}
                                </flux:badge>
                            </td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('ordenes.edit', $orden)">
                                        Editar
                                    </flux:button>

                                    <form action="{{ route('ordenes.destroy', $orden) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta orden?')">
                                        @csrf
                                        @method('DELETE')
                                        <flux:button size="sm" variant="danger" icon="trash" type="submit">
                                            Eliminar
                                        </flux:button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-zinc-500">No hay ordenes de produccion.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>