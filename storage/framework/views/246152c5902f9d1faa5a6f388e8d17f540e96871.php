<?php echo Form::open(['route' => 'livewire.tools.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']); ?>


<?php echo Form::label('name', 'Nombre:', ['class' => 'negrita']); ?>

<?php echo Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']); ?>

<?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<?php echo Form::label('stock', 'Stock:', ['class' => 'negrita']); ?>

<?php echo Form::number('stock', null, ['class' => 'form-control', 'placeholder' => 'Stock', 'required' => 'required']); ?>

<?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<?php echo Form::label('id_area', 'Area:', ['class' => 'negrita']); ?>

<br> <?php echo Form::select('id_area', $area,'', [
    'class' => 'form-control',
    'placeholder' => 'Nombre de Area',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['id_area'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<br>
<?php echo Form::label('id_brand', 'Marca:', ['class' => 'negrita']); ?>

<br> <?php echo Form::select('id_brand', $brand, '',[
    'class' => 'form-control',
    'placeholder' => 'Marca',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['id_brand'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
<br>

<?php echo Form::label('id_category', 'Categoria:', ['class' => 'negrita']); ?>

<br> <?php echo Form::select('id_category', $category,'', [
    'class' => 'form-control',
    'placeholder' => 'Categoria',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['id_category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
<br>
<?php echo Form::label('status', 'Estado:', ['class' => 'negrita']); ?>

<?php echo Form::select(
    'status',
    [
        'Disponible' => 'Disponible',
        'Reparación' => 'Reparación',
        'Espera' => 'Espera',
        'Espera' => 'Espera',
        'Prestado' => 'Prestado',
        'Baja' => 'Baja',
    ],
    'Disponible',
    ['class' => 'form-control', 'placeholder' => 'Seleccione Estado'],
); ?>


<?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>



<?php echo Form::label('medida', 'medida:', ['class' => 'negrita']); ?>

<?php echo Form::text('medida', null, ['class' => 'form-control', 'placeholder' => 'medida']); ?>



<?php echo Form::label('codigo', 'codigo:', ['class' => 'negrita']); ?>

<?php echo Form::number('codigo', null, ['class' => 'form-control', 'placeholder' => 'codigo', 'required' => 'required']); ?>

<?php $__errorArgs = ['codigo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<?php echo Form::label('material', 'material:', ['class' => 'negrita']); ?>

<?php echo Form::text('material', null, ['class' => 'form-control', 'placeholder' => 'material']); ?>



<?php echo Form::label('description', 'Descripción:', ['class' => 'negrita']); ?>

<br>
<?php echo e(Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...'])); ?>



<br>
<?php echo Form::submit('Guardar', ['class' => 'btn btn-primary']); ?>

<?php echo Form::close(); ?>

<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/tools/create.blade.php ENDPATH**/ ?>