<x-layouts.app :title="'Clientes'">
    <div class="flex flex-col gap-4">

        <div class="flex items-center justify-between">
            <flux:heading size="xl">Clientes</flux:heading>
            <flux:button variant="primary" icon="plus" :href="route('clientes.create')">
                Nuevo cliente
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

        <table id="t-clientes" class="data-table display text-sm" width="100%">
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Documento</th>
                        <th>Telefono</th>
                        <th>Correo</th>
                        <th>Tipo</th>
                        <th>Registro</th>
                        <th>Estado</th>
                        <th class="no-exportar">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clientes as $cliente)
                        <tr>
                            <td class="font-medium">{{ $cliente->persona->nombres }} {{ $cliente->persona->apellidos }}</td>
                            <td>{{ $cliente->persona->tipo_documento }} {{ $cliente->persona->numero_documento }}</td>
                            <td>{{ $cliente->persona->telefono }}</td>
                            <td>{{ $cliente->persona->correo }}</td>
                            <td>{{ $cliente->tipo_cliente }}</td>
                            <td>{{ $cliente->fecha_registro->format('d/m/Y') }}</td>
                            <td>
                                <flux:badge size="sm" :color="$cliente->estado == 'Activo' ? 'green' : 'zinc'">
                                    {{ $cliente->estado }}
                                </flux:badge>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <flux:button size="sm" icon="pencil-square" :href="route('clientes.edit', $cliente)" title="Editar" />

                                    <form action="{{ route('clientes.destroy', $cliente) }}" method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este cliente?')">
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