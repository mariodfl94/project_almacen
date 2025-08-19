<?php $__env->startSection('title', 'Herramienta'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Herramientas</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.tools.index')); ?>" class="nav-link disabled">Herramientas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.entrancearts.index')); ?>" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.deliveryarts.toold')); ?>" class="nav-link">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.devs.index')); ?>" class="nav-link">Devoluciones</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.deliveryarts.demanda')); ?>" class="nav-link">Demanda</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.restrictdeliveries.index')); ?>" class="nav-link">Restricciones</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.brands.indext')); ?>" class="nav-link">Marcas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.categories.indext')); ?>" class="nav-link">Categorias</a>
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
        <a href="<?php echo e(route('livewire.tools.create')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Importar Excel</a>
        <a href="<?php echo e(route('livewire.tools.export')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Exportar Excel</a>
        <a href="<?php echo e(route('livewire.tools.pdf')); ?>" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Exportar Pdf</a>

        <hr />
    <div class="collapse" id="collapseExample">
        <div class="card card-body">
            <?php echo $__env->make('livewire.tools.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>



    <div class="card">
        <div class="card-body">



            <table id="tools" class="table table-striped" style="width:100%">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th>nombre</th>
                        
                        <th>Código</th>
                        <th>Medida</th>
                        <th>Material</th>
                        <th>area</th>
                        <th>stock</th>
                        
                        <th>Estado</th>
                        

                        <th>descripcion</th>
                        
                        
                        <th>modificar</th>
                        
                        <th>eliminar</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $tools; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tool): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <th><?php echo e($tool->id); ?></th>
                            <td><?php echo e($tool->name); ?></td>
                            
                            <td><?php echo e($tool->codigo); ?></td>
                            <td><?php echo e($tool->medida); ?></td>
                            <td><?php echo e($tool->material); ?></td>
                            <td><?php echo e($tool->id_area); ?></td>
                            <td><?php echo e($tool->stock); ?></td>
                            <td><?php echo e($tool->status); ?></td>
                            

                            <td><?php echo e($tool->description); ?> </td>
                            

                            
                            <td>
                                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                Modificar
                            </button> 
                            <div class="collapse" id="Example">
                                <div class="card card-body">
                                    <?php echo $__env->make('livewire.tools.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            </div>

                                
                               

                             

                            </td>
                            
                            <td>
                                <form action="<?php echo e(route('livewire.tools.destroy', $tool)); ?>"method="POST">
                                    <?php echo method_field('delete'); ?>
                                    <?php echo csrf_field(); ?>
                                    <input type="submit" value="Eliminar"
                                        class="btn btn-danger btn-xs"onclick="return confirm('¿Seguro que deseas eliminar el dato?')">
                            </td>
                            
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>



    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>

    <link rel="stylesheet" href="owlcarousel/owl.carousel.min.css">
    <link rel="stylesheet" href="owlcarousel/owl.theme.default.min.css">
    <link rel="stylesheet" href="<?php echo e(URL::asset('css/owl.css')); ?>" />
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

    <script src="<?php echo e(asset('js/app.js')); ?>" defer></script>
    <script src="/resources/js/app.js"></script>
    <script src="/resources/js/bootstrap.js"></script>

    <script>
        new DataTable('#tools', {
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


<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/tools/tools.blade.php ENDPATH**/ ?>