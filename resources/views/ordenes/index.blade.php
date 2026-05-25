<h1>Órdenes</h1>

@foreach($ordenes as $orden)

    <div style="border:1px solid black; margin:10px; padding:10px;">

        <h3>Orden #{{ $orden->id }}</h3>

        <p>Estado: {{ $orden->estado }}</p>

        <p>Total: ${{ $orden->total }}</p>

        <h4>Platillos:</h4>

        <ul>

            @foreach($orden->detalles as $detalle)

                <li>
                    {{ $detalle->platillo->nombre }}
                    -
                    Cantidad: {{ $detalle->cantidad }}
                </li>

            @endforeach

        </ul>

        <a href="/orden/{{ $orden->id }}/estado">
            Cambiar Estado
        </a>

    </div>

@endforeach