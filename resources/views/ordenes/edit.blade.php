<x-layouts.app :title="'Editar orden de produccion'">
    <div class="flex max-w-xl flex-col gap-4">
        <flux:heading size="xl">Orden de produccion #{{ $orden->id_orden_produccion }}</flux:heading>

        <flux:text>
            Pedido #{{ $orden->id_pedido }}.
            Al pasar a <strong>En proceso</strong> se guarda la fecha de inicio y el pedido pasa a En produccion;
            al pasar a <strong>Finalizada</strong> se guarda la fecha de fin.
        </flux:text>

        <form action="{{ route('ordenes.update', $orden) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <flux:select name="id_usuario" label="Operario asignado">
                @foreach ($operarios as $operario)
                    <option value="{{ $operario->id_usuario }}" @selected(old('id_usuario', $orden->id_usuario) == $operario->id_usuario)>
                        {{ $operario->empleado?->persona?->nombres }} {{ $operario->empleado?->persona?->apellidos }} ({{ $operario->nombre_usuario }})
                    </option>
                @endforeach
            </flux:select>

            <flux:select name="estado_orden" label="Estado">
                @foreach (['Pendiente', 'En proceso', 'Finalizada'] as $estado)
                    <option value="{{ $estado }}" @selected(old('estado_orden', $orden->estado_orden) == $estado)>{{ $estado }}</option>
                @endforeach
            </flux:select>

            <flux:textarea name="observaciones" label="Observaciones (opcional)" rows="3" maxlength="500">{{ old('observaciones', $orden->observaciones) }}</flux:textarea>

            <div class="flex gap-2">
                <flux:button variant="primary" type="submit">Guardar cambios</flux:button>
                <flux:button :href="route('ordenes.index')">Cancelar</flux:button>
            </div>
        </form>
    </div>
</x-layouts.app>