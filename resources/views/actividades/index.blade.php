<x-layouts.app :title="'Actividades de produccion'">
    <div class="flex flex-col gap-4">

        <div class="flex items-center justify-between">
            <flux:heading size="xl">Actividades de produccion</flux:heading>
            <flux:button variant="primary" icon="plus" :href="route('actividades.create')">
                Nueva actividad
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
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Orden</th>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">Responsable</th>
                        <th class="p-3">Observacion</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($actividades as $actividad)
                        <tr class="border-t border-zinc-200 dark:border-zinc-700">
                            <td class="p-3">{{ $actividad->fecha_evento?->format('d/m/Y H:i') }}</td>
                            <td class="p-3">
                                #{{ $actividad->id_orden_produccion }}
                                <span class="text-xs text-zinc-500">({{ $actividad->orden_produccion?->estado_orden }})</span>
                            </td>
                            <td class="p-3 font-medium">{{ $actividad->actividad }}</td>
                            <td class="p-3">{{ $actividad->usuario?->nombre_usuario }}</td>
                            <td class="p-3">{{ $actividad->observacion }}</td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('actividades.edit', $actividad)">
                                        Editar
                                    </flux:button>

                                    <form action="{{ route('actividades.destroy', $actividad) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta actividad?')">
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
                            <td colspan="6" class="p-6 text-center text-zinc-500">No hay actividades registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>