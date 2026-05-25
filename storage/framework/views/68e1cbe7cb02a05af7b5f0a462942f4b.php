<?php
    use Illuminate\Support\Facades\Auth;
?>

<h1>Dashboard</h1>

<p>Bienvenido <?php echo e(Auth::user()->name); ?></p>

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
</a><?php /**PATH /var/www/html/resources/views/dashboard.blade.php ENDPATH**/ ?>