<x-layouts.app :title="'Nueva categoria'">
    <div class="flex max-w-xl flex-col gap-4">
        <flux:heading size="xl">Nueva categoria</flux:heading>

        <form action="{{ route('categorias.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            @include('categorias._campos')

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit">Guardar</flux:button>
                <flux:button :href="route('categorias.index')">Cancelar</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>