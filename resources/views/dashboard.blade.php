@php
    use Illuminate\Support\Facades\Auth;
@endphp

<h1>Dashboard</h1>

<p>Bienvenido {{ Auth::user()->name }}</p>

<a href="/menu">
    Ir al menú
</a>

<br><br>

<a href="/ordenes">
    Ver órdenes
</a>

<br><br>

<a href="/platillos">
    Administrar platillos
</a>