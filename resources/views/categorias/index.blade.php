<x-layouts.app :title="'Categorias'">
    <div class="flex flex-col gap-4">

        <div class="flex items-center justify-between">
            <flux:heading size="xl">Categorias</flux:heading>
            <flux:button variant="primary" icon="plus" :href="route('categorias.create')">
                Nueva categoria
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

        <table id="t-categorias" class="data-table display text-sm" width="100%">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripcion</th>
                        <th>Productos</th>
                        <th>Estado</th>
                        <th class="no-exportar">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categorias as $categoria)
                        <tr>
                            <td class="font-medium">{{ $categoria->nombre_categoria }}</td>
                            <td>{{ $categoria->descripcion_categoria }}</td>
                            <td>{{ $categoria->productos_count }}</td>
                            <td>
                                <flux:badge size="sm" :color="$categoria->estado == 'Activo' ? 'green' : 'zinc'">
                                    {{ $categoria->estado }}
                                </flux:badge>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('categorias.edit', $categoria)" title="Editar" />

                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta categoria?')">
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