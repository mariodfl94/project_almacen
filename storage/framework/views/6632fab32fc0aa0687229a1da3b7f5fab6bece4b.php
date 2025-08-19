<?php $__env->startSection('title', 'Categorias'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Categorias de Herramientas</h1>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.tools.index')); ?>" class="nav-link" href="#">Herramientas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.entrancearts.index')); ?>" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.deliveryarts.index')); ?>" class="nav-link">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="#profile" class="nav-link" href="#">Devoluciones</a>
                </li>
                <li class="nav-item">
                    <a href="#profile" class="nav-link" href="#">Demanda</a>
                </li>

                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.brands.index')); ?>" class="nav-link" href="#">Marcas</a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('livewire.categories.index')); ?>" class="nav-link disabled"
                        href="#">Categorias</a>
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

            <p>
                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
                    aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                    Nuevo
                </button>


                <a href="<?php echo e(route('livewire.categories.import')); ?>" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>
                <a href="<?php echo e(route('livewire.categories.export')); ?>" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>
                <a href="<?php echo e(route('livewire.categories.pdf')); ?>" class="btn btn-danger" role="button"
                    aria-disabled="true"><span class="far fa-file-pdf"></span> Exportar Pdf</a>
            </p>
            <hr />

            <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    <?php echo $__env->make('livewire.categories.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </div>
            </div>

            <div class="card">
                <div class="card-body">

                    <table id="cat" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Marca</th>
                                <th>Modificar</th>
                                <td>Eliminar</td>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=0; ?>  
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <?php $i++;echo ('<th>'.$i.'</th>'); ?>
                                    <td><?php echo e($category->categories); ?></td>
                                    <td>
                                     
                                        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                        aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                        Modificar
                                    </button> 
                                    <div class="collapse" id="Example">
                                        <div class="card card-body">
                                            <?php echo $__env->make('livewire.categories.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                        </div>
                                    </div>
                                  
    </td>
                                    <td>
                                        <form action="<?php echo e(route('livewire.categories.destroy', $category)); ?>"method="POST">
                                            <?php echo method_field('delete'); ?>
                                            <?php echo csrf_field(); ?>
                                            <input type="submit" value="Eliminar" class="btn btn-danger btn-xs" onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >

                                    </td>

                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>





        </div>
    </div>


<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>


    <!--
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">
    -->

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
        var table = new DataTable('#cat', {
            language: {
                url: '//cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json',
            },
        });
    </script>
<?php $__env->stopSection(); ?>


<!--final ---Status-->

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/categories/categories.blade.php ENDPATH**/ ?>