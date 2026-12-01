<flux:input name="nombre_categoria" label="Nombre de la categoria" maxlength="50" required
            :value="old('nombre_categoria', $categoria->nombre_categoria ?? '')" />

<flux:textarea name="descripcion_categoria" label="Descripcion (opcional)" rows="2" maxlength="200">{{ old('descripcion_categoria', $categoria->descripcion_categoria ?? '') }}</flux:textarea>

<flux:select name="estado" label="Estado">
    <option value="Activo" @selected(old('estado', $categoria->estado ?? 'Activo') == 'Activo')>Activo</option>
    <option value="Inactivo" @selected(old('estado', $categoria->estado ?? '') == 'Inactivo')>Inactivo</option>
</flux:select>