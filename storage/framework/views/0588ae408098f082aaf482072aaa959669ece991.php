<?php $__env->startSection('title', 'Proveedores'); ?>

<?php $__env->startSection('content_header'); ?>
    <h1>Proveedores</h1>
<?php $__env->stopSection(); ?>



<?php $__env->startSection('content'); ?>


<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
          <li class="nav-item">
              <a href="<?php echo e(route('livewire.shoppings.index')); ?>" class="nav-link ">Compras</a>
          </li>
          <li class="nav-item">
              <a href="<?php echo e(route('livewire.providers.index')); ?>" class="nav-link disabled">Proveedores</a>
          </li>
          <li class="nav-item">
              <a href="<?php echo e(route('livewire.returnes.index')); ?>" class="nav-link">Envios</a>
          </li>

      </ul>
  </div>
</nav>




  <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
      aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
      Nuevo
  </button>
  <a href="<?php echo e(route('livewire.providers.create')); ?>" class="btn btn-success" role="button"
      aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>
  <a href="<?php echo e(route('livewire.providers.export')); ?>" class="btn btn-success" role="button"
      aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>
  <a href="<?php echo e(route('livewire.providers.pdf')); ?>" class="btn btn-danger" role="button"
      aria-disabled="true"><span class="far fa-file-pdf"></span> Exportar Pdf</a>

  <hr />
<div class="collapse" id="collapseExample">
  <div class="card card-body">
      <?php echo $__env->make('livewire.providers.create', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
  </div>
</div>









<div class="card">
  <div class="card-body">

<table id="prov" class="table table-striped" style="width:100%">
  <thead>
   
     
      <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>N.I.T.</th>
          <th>Dirección</th>
          <th>Contacto</th>
          <th>Región</th>
          <th>Estado</th>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('livewire.providers.edit')): ?>
          <th>Modificar</th>
          <th>Eliminar</th>
          <?php endif; ?>
          
      </tr>
    </thead>
  <tbody>
  <?php $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
          <th><?php echo e($provider->id); ?></th>
          <td><?php echo e($provider->name); ?></td>
          <td><?php echo e($provider->nit); ?></td>
          <td><?php echo e($provider->address); ?></td>
          <td><?php echo e($provider->cell); ?></td>
          <td><?php echo e($provider->region); ?></td>
          <td><?php echo e($provider->estatus); ?></td>
          <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('livewire.providers.edit')): ?>
          <td>
            <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
            aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
            Modificar
        </button> 
        <div class="collapse" id="Example">
            <div class="card card-body">
                <?php echo $__env->make('livewire.providers.edit', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
             </td> <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('livewire.providers.destroy')): ?>
           <td><form action="<?php echo e(route('livewire.providers.destroy',$provider)); ?>"method="POST">
          <?php echo method_field('delete'); ?>
          <?php echo csrf_field(); ?>
          <input type="submit" value="Eliminar" class="btn btn-danger btn-xs" onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >
          </td>
            <?php endif; ?>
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
      new DataTable('#prov',{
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

<?php echo $__env->make('adminlte::page', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/providers/providers.blade.php ENDPATH**/ ?>