<x-layouts.app :title="'Editar actividad'">
    <div class="flex max-w-xl flex-col gap-4">
        <flux:heading size="xl">Editar actividad</flux:heading>

        <flux:text>
            Orden #{{ $actividad->id_orden_produccion }} · registrada el {{ $actividad->fecha_evento?->format('d/m/Y H:i') }}
        </flux:text>

        <form action="{{ route('actividades.update', $actividad) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            @include('actividades._campos')

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit">Guardar cambios</flux:button>
                <flux:button :href="route('actividades.index')">Cancelar</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>