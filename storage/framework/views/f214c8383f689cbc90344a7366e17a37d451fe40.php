<?php $__env->startSection('title', 'Envios'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Envios</h1>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('content'); ?>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.shoppings.index')); ?>" class="nav-link">Compras</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.providers.index')); ?>" class="nav-link">Proveedores</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.returnes.index')); ?>" class="nav-link disabled">Envios</a>
                </li>
                
            </ul>
        </div>
    </nav>

    <?php if(session('mensaje')): ?>
        <div class='alert alert-danger'>
            <strong><?php echo e(session('mensaje')); ?></strong>
        </div>
    <?php endif; ?>



    <P>
        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
            aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
            Nuevo
        </button>
        <a href="<?php echo e(route('livewire.returnes.create')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Importar Excel</a>
        <a href="<?php echo e(route('livewire.returnes.export')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Exportar Excel</a>
        <a href="<?php echo e(route('livewire.returnes.pdf')); ?>" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Exportar Pdf</a>
        <a href="<?php echo e(route('livewire.returnes.pdf')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Método Promedio Ponderado</a>
        <a href="<?php echo e(route('livewire.returnes.pdf')); ?>" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Método Promedio Ponderado</a>


        <hr />
    <div class="collapse" id="collapseExample">
        <div class="card card-body">
            <?php echo $__env->make('livewire.returns.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>







    <div class="card">
        <div class="card-body">
            <table id="returnes" class="table table-striped" style="width:100%">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th></th>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Cantidad</th>
                        <th>Costo Unitario</th>
                        <th>Costo Total</th>
                        <th>Proveedor</th>
                        <th>Descripción</th>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('livewire.returnes.edit')): ?>
                            <th>Modificar</th>
                        <?php endif; ?>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('livewire.returnes.destroy')): ?>
                            <th>Eliminar</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $returnses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $returne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <th><?php echo e($returne->id); ?></th>
                            <th>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked">
                                    
                            </th>
                            <td><?php echo e($returne->article); ?></td>
                            
                            <td><?php echo e($returne->date); ?></td>
                            <td><?php echo e($returne->amount); ?></td>
                            <td><?php echo e($returne->cost_un); ?></td>
                            <td><?php echo e($returne->cost_to); ?></td>
                            <td><?php echo e($returne->provider->name); ?></td>
                            <td><?php echo e($returne->description); ?> </td>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('livewire.returnes.edit')): ?>
                                <td>
                                    <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                    aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                    Modificar
                                </button> 
                                <div class="collapse" id="Example">
                                    <div class="card card-body">
                                        <?php echo $__env->make('livewire.returnes.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                    </div>
                                </div>
                                    
                                </td>
                            <?php endif; ?>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('livewire.returnes.destroy')): ?>
                                <td>
                                    <form action="<?php echo e(route('livewire.returnes.destroy', $returne)); ?>"method="POST">
                                        <?php echo method_field('delete'); ?>
                                        <?php echo csrf_field(); ?>
                                        <input type="submit" value="Eliminar" class="btn btn-danger btn-xs"
                                            onclick="return confirm('¿Seguro que deseas eliminar el dato?')">
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
    <form action="route<?php echo e('livewire.returnes.store'); ?>" method="POST">
        <table>
            <?php echo e(csrf_field()); ?>

            <thead>
            <tr role="row">
                <th>Name</th>
                <th>Date</th>
                <th>Attended</th>
            </thead>
            <tbody>
    
            <?php date_default_timezone_set('Asia/Baghdad') ?>
            <?php $__currentLoopData = $returnses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $returne): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <input type="hidden" name="returne_id[]" id="" value="<?php echo e($returne->id); ?>">
                <input type="hidden" name="date" value="<?php echo e(date('Y-m-d')); ?>">
                <td colspan=""> <?php echo e($returne->name); ?> </td>
                <td colspan=""> <?php echo e(date('Y-m-d')); ?> </td>
                <td colspan="1">
                    <input style="border:none" type="checkbox" name="attended[]" id="">
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    
            </tbody>
    
        </table>
    
        <button type="submit" class="btn btn-block btn-primary btn-lg">
            Insert
        </button>
    </form>
        </div></div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link rel="stylesheet" href="/css/admin_custom.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">

<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
    <script>
        new DataTable('#returnes', {
            responsive: true,
            autowidth: false,

            "language": {
                "decimal": ",",
                "thousands": ".",
                "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "infoPostFix": "",
                "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                "loadingRecords": "Cargando...",
                "lengthMenu": "Mostrar _MENU_ registros",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                },
                "processing": "Procesando...",
                "search": "Buscar:",
                "searchPlaceholder": "Buscar",
                "zeroRecords": "No se encontraron resultados",
                "emptyTable": "Ningún dato disponible en esta tabla",
                "aria": {
                    "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sortDescending": ": Activar para ordenar la columna de manera descendente"
                },
            }
        });
    </script>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/returns/returns.blade.php ENDPATH**/ ?>