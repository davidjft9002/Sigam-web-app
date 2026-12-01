<x-layouts.app :title="'Materiales'">
    <div class="flex flex-col gap-4">

        <div class="flex items-center justify-between">
            <flux:heading size="xl">Materiales</flux:heading>
            <flux:button variant="primary" icon="plus" :href="route('materiales.create')">
                Nuevo material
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

        <table id="t-materiales" class="data-table display text-sm" width="100%">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Unidad</th>
                        <th>Stock actual</th>
                        <th>Stock minimo</th>
                        <th>Estado</th>
                        <th class="no-exportar">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materiales as $material)
                        <tr>
                            <td class="font-medium">{{ $material->nombre_material }}</td>
                            <td>{{ $material->unidad_medida }}</td>
                            <td class="{{ $material->stock_actual <= $material->stock_minimo ? 'font-bold text-red-500' : '' }}">
                                {{ $material->stock_actual }}
                            </td>
                            <td>{{ $material->stock_minimo }}</td>
                            <td>
                                <flux:badge size="sm" :color="$material->estado == 'Activo' ? 'green' : 'zinc'">
                                    {{ $material->estado }}
                                </flux:badge>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('materiales.edit', $material)" title="Editar" />

                                    <form action="{{ route('materiales.destroy', $material) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este material?')">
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