<h1>Crear Platillo</h1>

<form action="{{ route('platillos.store') }}" method="POST">
    @csrf

    <label>Nombre:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"></textarea><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="precio"><br><br>

    <label>Categoría:</label><br>
    <select name="categoria_id">
        @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}">
                {{ $categoria->categoria }}
            </option>
        @endforeach
    </select><br><br>

    <label>Disponible:</label>
    <input type="checkbox" name="disponible" value="1"><br><br>

    <button type="submit">
        Guardar Platillo
    </button>
</form>