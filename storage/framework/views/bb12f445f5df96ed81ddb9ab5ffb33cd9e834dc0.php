<?php echo Form::open(['route' => 'livewire.shoppings.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']); ?>




<?php echo Form::label('article', 'Producto:', ['class' => 'negrita']); ?>

<?php echo Form::text('article', null, ['class' => 'form-control', 'placeholder' => 'Producto', 'required' => 'required']); ?>

<?php $__errorArgs = ['article'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


<?php echo Form::label('date', 'fecha:', ['class' => 'negrita']); ?>

<?php echo Form::date('date', null, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de date',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<?php echo Form::label('amount', 'Cantidad :', ['class' => 'subrayado']); ?>

<?php echo Form::number('amount', null, [
    'class' => 'form-control',
    'placeholder' => 'cantidad',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<?php echo Form::label('cost_un', 'Costo:  [Bs]', ['class' => 'subrayado']); ?>

<?php echo Form::number('cost_un', null, [
    'class' => 'form-control',
    'placeholder' => 'Costo',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['cost_un'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


<?php echo Form::label('id_provider', 'Proveedor:', ['class' => 'negrita']); ?>

<br> <?php echo Form::select('id_provider', $provider,'', [
    'class' => 'form-control',
    'placeholder' => 'Proveedor',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['id_provider'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
<?php echo Form::label('description', 'Descripción:', ['class' => 'negrita']); ?>

<br>
<?php echo e(Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...', 'required' => 'required'])); ?>




<!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    <?php echo Form::label('path', 'Selecciona una imagen:', ['class' => 'negrita']); ?>

    <?php echo Form::file('imagen', null, ['required' => 'true']); ?>

<BR> -->

<!--   <br> TEXTO GRANDE
    <?php echo Form::label('descripcion', 'Descripción:', ['class' => 'negrita']); ?>

    <?php echo e(Form::textarea('descripcion', null, ['placeholder' => 'Ingresa una descripción acá...', 'required' => 'required'])); ?>

-->
<br>
<?php echo Form::submit('Guardar', ['class' => 'btn btn-primary']); ?>

<?php echo Form::close(); ?>

<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/shoppings/create.blade.php ENDPATH**/ ?>