<x-layouts.app :title="'Nueva actividad'">
    <div class="flex max-w-xl flex-col gap-4">
        <flux:heading size="xl">Registrar actividad de produccion</flux:heading>

        <flux:text>Solo aparecen las ordenes que no estan Finalizadas. La fecha se guarda sola.</flux:text>

        <form action="{{ route('actividades.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            <flux:select name="id_orden_produccion" label="Orden de produccion">
                <option value="">Seleccione...</option>
                @foreach ($ordenes as $orden)
                    <option value="{{ $orden->id_orden_produccion }}" @selected(old('id_orden_produccion') == $orden->id_orden_produccion)>
                        Orden #{{ $orden->id_orden_produccion }} - Pedido #{{ $orden->id_pedido }} ({{ $orden->estado_orden }})
                    </option>
                @endforeach
            </flux:select>

            @include('actividades._campos')

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit">Guardar</flux:button>
                <flux:button :href="route('actividades.index')">Cancelar</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>