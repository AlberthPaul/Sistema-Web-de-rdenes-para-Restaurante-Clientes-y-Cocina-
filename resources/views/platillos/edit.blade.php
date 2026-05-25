<h1>Editar Platillo</h1>

<form action="{{ route('platillos.update', $platillo->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="{{ $platillo->nombre }}"><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion">{{ $platillo->descripcion }}</textarea><br><br>

    <label>Precio:</label><br>
    <input type="number" step="0.01" name="precio" value="{{ $platillo->precio }}"><br><br>

    <label>Categoría:</label><br>

    <select name="categoria_id">

        @foreach($categorias as $categoria)

            <option
                value="{{ $categoria->id }}"
                {{ $platillo->categoria_id == $categoria->id ? 'selected' : '' }}
            >
                {{ $categoria->categoria }}
            </option>

        @endforeach

    </select>

    <br><br>

    <button type="submit">
        Actualizar
    </button>
</form>
<br>

<a href="{{ route('platillos.index') }}">
    Volver
</a>