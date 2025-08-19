<?php echo Form::open(['route' => 'livewire.explosives.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']); ?>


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

<?php echo Form::label('Cantidad máxima', 'Cantidad máxima:', ['class' => 'negrita']); ?>

<?php echo Form::number('cant_max', null, [
    'class' => 'form-control',
    'placeholder' => 'Cantidad máxima',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['cant_max'];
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

<br> <?php echo Form::select('id_area', $area, '',[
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


<?php echo Form::label('id_category', 'Categoria:', ['class' => 'negrita']); ?>

<?php echo Form::select('id_category', $category, '',[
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

<?php echo Form::label('unidad', 'unidad:', ['class' => 'negrita']); ?>

<?php echo Form::text('unidad', null, ['class' => 'form-control', 'placeholder' => 'unidad']); ?>

<?php $__errorArgs = ['vencity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<?php echo Form::label('vencity', 'vencity:', ['class' => 'negrita']); ?>

<?php echo Form::date('vencity', null, [
    'class' => 'form-control',
    'placeholder' => 'vencity',
    'required' => 'required',
]); ?>





<?php echo Form::label('description', 'Descripción:', ['class' => 'negrita']); ?>

<br>
<?php echo e(Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...'])); ?>



<br>
<?php echo Form::submit('Guardar', ['class' => 'btn btn-primary']); ?>

<?php echo Form::close(); ?>


























<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/explosives/create.blade.php ENDPATH**/ ?>