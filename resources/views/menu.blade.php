<h1>Menú del Restaurante</h1>

@if(session('success'))

    <p style="color:green;">
        {{ session('success') }}
    </p>

@endif

<form action="{{ route('orden.store') }}" method="POST">

    @csrf

    @foreach($platillos as $platillo)

        <div style="border:1px solid black; padding:10px; margin:10px;">

            <h3>{{ $platillo->nombre }}</h3>

            <p>{{ $platillo->descripcion }}</p>

            <p>Precio: ${{ $platillo->precio }}</p>

            <label>Cantidad:</label>

            <input
                type="number"
                name="cantidad[{{ $platillo->id }}]"
                value="1"
                min="0"
            >

        </div>

    @endforeach

    <button type="submit">
        Crear Orden
    </button>

</form>