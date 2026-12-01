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

        <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-700">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-100 dark:bg-zinc-900">
                    <tr>
                        <th class="p-3">Nombre</th>
                        <th class="p-3">Descripcion</th>
                        <th class="p-3">Productos</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categorias as $categoria)
                        <tr class="border-t border-zinc-200 dark:border-zinc-700">
                            <td class="p-3 font-medium">{{ $categoria->nombre_categoria }}</td>
                            <td class="p-3">{{ $categoria->descripcion_categoria }}</td>
                            <td class="p-3">{{ $categoria->productos_count }}</td>
                            <td class="p-3">
                                <flux:badge size="sm" :color="$categoria->estado == 'Activo' ? 'green' : 'zinc'">
                                    {{ $categoria->estado }}
                                </flux:badge>
                            </td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('categorias.edit', $categoria)">
                                        Editar
                                    </flux:button>

                                    <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar esta categoria?')">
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
                            <td colspan="5" class="p-6 text-center text-zinc-500">No hay categorias registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>