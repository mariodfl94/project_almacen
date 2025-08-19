<?php $__env->startSection('title', 'Usuarios'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Usuarios</h1>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('content'); ?>

    <?php if(session('mensaje')): ?>
        <div class='alert alert-danger'>
            <strong><?php echo e(session('mensaje')); ?></strong>
        </div>
    <?php endif; ?>





    


    <a href="<?php echo e(route('livewire.users.create')); ?>" class="btn btn-primary" role="button" aria-disabled="true"><span
            class="fab fa-dochub"></span> Nuevo</a>
    
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModal">
        <span class="far fa-file-excel"></span> Importar Excel
    </button>
    <a href="<?php echo e(route('livewire.users.export')); ?>" class="btn btn-success" role="button" aria-disabled="true"><span
            class="far fa-file-excel"></span> Exportar Excel</a>
    <a href="<?php echo e(route('livewire.users.pdf')); ?>" class="btn btn-danger" role="button" aria-disabled="true"><span
            class="far fa-file-pdf"></span> Exportar Pdf</a>

    <hr />






    <!-- Modal import excel-->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <!--formulario-->
                <h5> Seleccione Archivo a importar</h5>
                <hr>
                Debe seleccionar un archivo excel además de tener las mismas columnas como se ve en pantalla
                <hr>
                <form action="<?php echo e(url('uimport')); ?>" method="post" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="col-md-6">
                        <input type="file" id="documento" name="documento" placeholder="seleccione" class="form-control">
                    </div>
                    <hr>
                    <hr>
                    <div class="col-md-6">
                        <button class="btn btn-primary" type="submit" title="importar">Importar</button>
                    </div>
                </form>


                <!--fin formuklarios-->

            </div>
        </div>
    </div>
    <!-- fin modal-->
    






    <div class="card">
        <div class="card-body">

            <table id="users" class="table table-striped" style="width:100%">
                <thead>


                    <tr>
                        <th>ID</th>
                        <th>C.I.</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Sueldo</th>
                        <th>Cargo</th>
                        <th>Direccion</th>
                        <th>Contacto</th>
                        <th>e-mail</th>
                         <th>roles</th>
                        <th>modificar</th>
                        <th>eliminar</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <th><?php echo e($user->id); ?></th>
                            <td><?php echo e($user->ci); ?></td>
                            <td><?php echo e($user->name); ?></td>
                            <td><?php echo e($user->surname); ?></td>
                            <td><?php echo e($user->sueldo); ?></td>
                            <td><?php echo e($user->cargo); ?></td>
                            <td><?php echo e($user->address); ?></td>
                            <td><?php echo e($user->contacts); ?></td>
                            <td><?php echo e($user->email); ?> </td>
                            
                            <td>

                                <?php $__empty_1 = true; $__currentLoopData = $user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <span class="badge badge-info"><?php echo e($role->name); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <span class="badge badge-danger">No roles</span>
                                <?php endif; ?>
                            </td>
                            </td>

                            <td>
                                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                Modificar
                            </button> 
                            <div class="collapse" id="Example">
                                <div class="card card-body">
                                    <?php echo $__env->make('livewire.users.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                </div>
                            </div>
                                
                                  </td>
                            
                            <td>
                                <form action="<?php echo e(route('livewire.users.destroy', $user)); ?>"method="POST">
                                    <?php echo method_field('delete'); ?>
                                    <?php echo csrf_field(); ?>
                                    <input type="submit" value="Eliminar" class="btn btn-danger btn-xs"onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >
                            </td>
                            
                        </tr>




                        <!--<div class="modal" id="modal-edit-customers<?php echo e($user->id); ?>">
          
          ...modal body .....
          <?php echo e($user->id); ?>

          
          </div>-->

                        <!-- Modal -->
                        <div class="modal fade" id="modal-edit-customers<?php echo e($user->id); ?>"tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        ... <?php echo e($user->id); ?>

                                        <?php echo $__env->make('livewire.users.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

                                    </div>
                                </div>
                            </div>
                        </div>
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
        new DataTable('#users', {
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/users/users.blade.php ENDPATH**/ ?>