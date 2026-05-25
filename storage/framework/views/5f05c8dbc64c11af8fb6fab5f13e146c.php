<h1>Menú del Restaurante</h1>

<?php if(session('success')): ?>

    <p style="color:green;">
        <?php echo e(session('success')); ?>

    </p>

<?php endif; ?>

<form action="<?php echo e(route('orden.store')); ?>" method="POST">

    <?php echo csrf_field(); ?>

    <?php $__currentLoopData = $platillos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $platillo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div style="border:1px solid black; padding:10px; margin:10px;">

            <h3><?php echo e($platillo->nombre); ?></h3>

            <p><?php echo e($platillo->descripcion); ?></p>

            <p>Precio: $<?php echo e($platillo->precio); ?></p>

            <label>Cantidad:</label>

            <input
                type="number"
                name="cantidad[<?php echo e($platillo->id); ?>]"
                value="1"
                min="0"
            >

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <button type="submit">
        Crear Orden
    </button>

</form><?php /**PATH /var/www/html/resources/views/menu.blade.php ENDPATH**/ ?>