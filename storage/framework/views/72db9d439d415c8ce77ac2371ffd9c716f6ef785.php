<?php $__env->startSection('title', 'Areas'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Areas de Herramientas</h1>
    <canvas style="background-color:purple;"width="1000" height="5" style="border:1px solid #000000;"></canvas>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.areas.areat')); ?>" class="nav-link disabled">Herramientas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.areas.areap')); ?>" class="nav-link">Pulperia</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.areas.aream')); ?>" class="nav-link">Canchamina</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.restrictentrances.index')); ?>" class="nav-link">Restricciones de entrada</a>
                </li>
            </ul>
        </div>
    </nav>





    <P>
        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
            aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
            Nuevo
        </button>
        <a href="<?php echo e(route('livewire.shoppings.create')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Importar Excel</a>
        <a href="<?php echo e(route('livewire.shoppings.export')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Exportar Excel</a>
        <a href="<?php echo e(route('livewire.shoppings.pdf')); ?>" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Exportar Pdf</a>

        <hr />
    <div class="collapse" id="collapseExample">
        <div class="card card-body">
            <?php echo $__env->make('livewire.areas.createt', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>





    
    <div class="card">
        <div class="card-body">
            <table id="areas" class="table table-striped" style="width:100%">
                <thead>


                    <tr>
                        <th>ID</th>
                        <th>Area</th>
                        <th>Cantidad maxima</th>
                        <th>Almacen</th>
                        <th>Descripcion</th>
                        <th>Operaciones</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <th><?php echo e($area->id); ?></th>
                            <td><?php echo e($area->area); ?></td>
                            <td><?php echo e($area->cant_max); ?></td>
                            <td><?php echo e($area->name); ?></td>
                            <td><?php echo e($area->description); ?> </td>
                            <td>
                                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                Modificar
                            </button> 
                            <div class="collapse" id="Example">
                                <div class="card card-body">
                                    <?php echo $__env->make('livewire.areas.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            </div>
                            </td>
                            <td>
                                <form action="<?php echo e(route('livewire.areas.destroy', $area)); ?>"method="POST">
                                    <?php echo method_field('delete'); ?>
                                    <?php echo csrf_field(); ?>
                                    <input type="submit" value="Eliminar" class="btn btn-danger btn-xs"
                                        onclick="return confirm('¿Seguro que deseas eliminar el dato?')">
                            </td>

                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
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
        new DataTable('#areas', {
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/areas/areat.blade.php ENDPATH**/ ?>