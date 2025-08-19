<?php $__env->startSection('title', 'Producto'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Productos</h1>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('content'); ?>


    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.products.index')); ?>" class="nav-link disabled" href="#">Productos</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.entrancearts.producte')); ?>" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.deliveryarts.productd')); ?>" class="nav-link ">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.brands.indexp')); ?>" class="nav-link ">Marcas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.categories.indexp')); ?>" class="nav-link ">Categorias</a>
                </li>
            </ul>
        </div>
    </nav>


    <?php if(session('mensaje')): ?>
        <div class='alert alert-danger'>
            <strong><?php echo e(session('mensaje')); ?></strong>
        </div>
    <?php endif; ?>



    

    <div class="card">
        <div class="card-body">


            <P>
                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
                    aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                    Nuevo
                </button>
                <a href="<?php echo e(route('livewire.products.import')); ?>" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>
                <a href="<?php echo e(route('livewire.products.export')); ?>" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>
                <a href="<?php echo e(route('livewire.products.pdf')); ?>" class="btn btn-danger" role="button"
                    aria-disabled="true"><span class="far fa-file-pdf"></span> Exportar Pdf</a>
            <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    <?php echo $__env->make('livewire.products.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>
            <hr />






            <table id="products" class="table table-striped" style="width: 100%;">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <!-- <th>Precio</th>-->
                        <th>Area</th>
                        <th>Stock</th>
                        <!--<th>Cantidad Máxima</th>-->
                        <th>Estado</th>
                        <th>Gráfica stock</th>
                        <th>Elaboración</th>
                        <th>Vencimiento</th>
                        <th>Gráfica Vencimiento</th>
                        <th>grupo</th>
                        <th>Descripción</th>
                        
                        
                        <th>modificar</th>
                        
                        <th>eliminar</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php $i=0; ?>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <?php
                                $i++;
                                echo '<th>' . $i . '</th>';
                            ?>
                            <td><?php echo e($product->name); ?></td>
                            
                            <td><?php echo e($product->id_area); ?></td>
                            <td><?php echo e($product->stock); ?></td>
                            
                            <td><?php echo e($product->status); ?></td>
                            <td>
                                <div class="progress">
                                    <?php
                                    $valorMin = 0;
                                    $valorMax = $product->cant_max;
                                    $valorObtenido = $product->stock;
                                    $mid = $valorMax * 0.5;
                                    $top = $valorMax * 0.85;
                                    // $porc=$valorObtenido;
                                    ?>
                                    <div class="progress-bar progress-bar-striped bg-success progress-bar-nuby progress-bar-striped active"
                                        role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>"
                                        aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>"
                                        style="width: <?php echo ($valorObtenido * 100) / $valorMax; ?>%">
                                    </div>

                                </div>
                            </td>
                            <td><?php echo e($product->elaboration); ?></td>
                            <td><?php echo e($product->vencity); ?></td>

                            <td>
                                <div class="progress">                                <?php

                                    //fecha actual
                                    $carbon = new \Carbon\Carbon();
                                    $now = $carbon::now()->format('Y-m-d');
                                    //fecha de tabla
                                    $valorMin = $product->elaboration;
                                    $fechaAntigua = $product->vencity;
                                    //resta
                                    $cantidadDias = $fechaAntigua->diffInDays($now);
                                   // $valorMin = 0;
                                    //$valorMin = $product->elaboration;
                                    $valorMax =  $fechaAntigua->diffInDays($valorMin);
                                    $valorObtenido = $cantidadDias; //$product->stock;
                                    $mid = $valorMax * 0.5;
                                    $top = $valorMax * 0.85;
if(!empty($valorMin)){
                                ?>
                                <div class="progress-bar progress-bar-striped bg-success progress-bar-nuby progress-bar-striped active"
                                    role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>"
                                    aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>"
                                    style="width: <?php echo ($valorObtenido * 100) / $valorMax; ?>%">
                                </div>
                                <?php
                            }else{ 
                                ?>
                                <div class="progress-bar progress-bar-striped bg-success progress-bar-nuby progress-bar-striped active"
                                    role="progressbar" aria-valuenow="<?php echo 0; ?>"
                                    aria-valuemin="<?php echo 0; ?>" aria-valuemax="<?php echo 0; ?>"
                                    style="width: <?php echo  0; ?>%">
                                </div>
                                <?php
                            }
                                ?>
                            </td>
                            <td><?php echo e($product->group); ?></td>
                            <td><?php echo e($product->description); ?> </td>
                            


                            
                            <td>
                                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                Modificar
                            </button> 
                            <div class="collapse" id="Example">
                                <div class="card card-body">
                                    <?php echo $__env->make('livewire.products.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            </div>
                                

                            </td>
                            
                            <td>
                                <form action="<?php echo e(route('livewire.products.destroy', $product)); ?>"method="POST">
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

    <script src="<?php echo e(asset('js/app.js')); ?>" defer></script>
    <script src="/resources/js/app.js"></script>
    <script src="/resources/js/bootstrap.js"></script>
    <script>
        var table = new DataTable('#products', {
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/products/products.blade.php ENDPATH**/ ?>