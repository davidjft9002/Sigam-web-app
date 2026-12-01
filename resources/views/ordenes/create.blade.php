<x-layouts.app :title="'Nueva orden de produccion'">
    <div class="flex max-w-xl flex-col gap-4">
        <flux:heading size="xl">Nueva orden de produccion</flux:heading>

        <flux:text>La orden se crea en estado Pendiente. Las fechas de inicio y fin se ponen solas al cambiar el estado.</flux:text>

        <form action="{{ route('ordenes.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf

            <flux:select name="id_pedido" label="Pedido">
                <option value="">Seleccione...</option>
                @foreach ($pedidos as $pedido)
                    @php $persona = $pedido->cotizacion?->cliente?->persona; @endphp
                    <option value="{{ $pedido->id_pedido }}" @selected(old('id_pedido') == $pedido->id_pedido)>
                        Pedido #{{ $pedido->id_pedido }} - {{ $persona?->nombres }} {{ $persona?->apellidos }} ({{ $pedido->estado_pedido }})
                    </option>
                @endforeach
            </flux:select>

            <flux:select name="id_usuario" label="Operario asignado">
                <option value="">Seleccione...</option>
                @foreach ($operarios as $operario)
                    <option value="{{ $operario->id_usuario }}" @selected(old('id_usuario') == $operario->id_usuario)>
                        {{ $operario->empleado?->persona?->nombres }} {{ $operario->empleado?->persona?->apellidos }} ({{ $operario->nombre_usuario }})
                    </option>
                @endforeach
            </flux:select>

            <flux:textarea name="observaciones" label="Observaciones (opcional)" rows="3" maxlength="500">{{ old('observaciones') }}</flux:textarea>

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit">Crear orden</flux:button>
                <flux:button :href="route('ordenes.index')">Cancelar</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>