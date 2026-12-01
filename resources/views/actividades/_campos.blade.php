<flux:input name="actividad" label="Actividad realizada" maxlength="150" required
            placeholder="Ej: Corte de material, Soldadura, Pintura..."
            :value="old('actividad', $actividad->actividad ?? '')" />

<flux:select name="id_usuario" label="Responsable">
    <option value="">Seleccione...</option>
    @foreach ($usuarios as $usuario)
        <option value="{{ $usuario->id_usuario }}"
            @selected(old('id_usuario', $actividad->id_usuario ?? '') == $usuario->id_usuario)>
            {{ $usuario->nombre_usuario }}
        </option>
    @endforeach
</flux:select>

<flux:input name="observacion" label="Observacion (opcional)" maxlength="200"
            :value="old('observacion', $actividad->observacion ?? '')" />