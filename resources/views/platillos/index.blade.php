<h1>Lista de Platillos</h1>

<a href="{{ route('platillos.create') }}">
    Crear Platillo
</a>

<hr>

@foreach($platillos as $platillo)

<div>
    <h3>{{ $platillo->nombre }}</h3>

    <p>{{ $platillo->descripcion }}</p>

    <p>$ {{ $platillo->precio }}</p>

    <p>
        Categoria:
        {{ $platillo->categoria->categoria }}
    </p>

    <a href="{{ route('platillos.edit', $platillo->id) }}">
        Editar
    </a>

    <form action="{{ route('platillos.destroy', $platillo->id) }}" method="POST">

        @csrf
        @method('DELETE')

        <button type="submit">
            Eliminar
        </button>

    </form>

</div>

<hr>
<a href="{{ route('platillos.edit', $platillo->id) }}">
    Editar
</a>

<form action="{{ route('platillos.destroy', $platillo->id) }}" method="POST">
    @csrf
    @method('DELETE')

    <button type="submit">
        Eliminar
    </button>
</form>
@endforeach