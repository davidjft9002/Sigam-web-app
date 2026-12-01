<x-layouts.app :title="'Editar categoria'">
    <div class="flex max-w-xl flex-col gap-4">
        <flux:heading size="xl">Editar categoria</flux:heading>

        <form action="{{ route('categorias.update', $categoria) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            @include('categorias._campos')

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit">Guardar cambios</flux:button>
                <flux:button :href="route('categorias.index')">Cancelar</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>