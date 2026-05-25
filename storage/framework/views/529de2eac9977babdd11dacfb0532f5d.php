<h1>Órdenes</h1>

<?php $__currentLoopData = $ordenes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orden): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div style="border:1px solid black; margin:10px; padding:10px;">

        <h3>Orden #<?php echo e($orden->id); ?></h3>

        <p>Estado: <?php echo e($orden->estado); ?></p>

        <p>Total: $<?php echo e($orden->total); ?></p>

        <h4>Platillos:</h4>

        <ul>

            <?php $__currentLoopData = $orden->detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detalle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <li>
                    <?php echo e($detalle->platillo->nombre); ?>

                    -
                    Cantidad: <?php echo e($detalle->cantidad); ?>

                </li>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </ul>

        <a href="/orden/<?php echo e($orden->id); ?>/estado">
            Cambiar Estado
        </a>

    </div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php /**PATH /var/www/html/resources/views/ordenes/index.blade.php ENDPATH**/ ?>