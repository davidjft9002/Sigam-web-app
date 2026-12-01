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

        <table id="t-actividades" class="data-table display text-sm" width="100%">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Orden</th>
                        <th>Estado de la orden</th>
                        <th>Actividad</th>
                        <th>Responsable</th>
                        <th>Observacion</th>
                        <th class="no-exportar">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($actividades as $actividad)
                        <tr>
                            <td>{{ $actividad->fecha_evento?->format('d/m/Y H:i') }}</td>
                            <td>#{{ $actividad->id_orden_produccion }}</td>
                            <td>{{ $actividad->orden_produccion?->estado_orden }}</td>
                            <td class="font-medium">{{ $actividad->actividad }}</td>
                            <td>{{ $actividad->usuario?->nombre_usuario }}</td>
                            <td>{{ $actividad->observacion }}</td>
                            <td>
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('actividades.edit', $actividad)" title="Editar" />

                                    <form action="{{ route('actividades.destroy', $actividad) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta actividad?')">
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