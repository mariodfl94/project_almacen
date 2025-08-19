<?php echo Form::open(['route'=>'livewire.categories.storee', 'method'=>'STORE', 'files' => true, 'role' => 'form']); ?>

    

    <?php echo Form::label('categories', 'Nombre:', array('class' => 'subrayado')); ?> 
    <?php echo Form::text('categories',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']); ?>

    <?php $__errorArgs = ['categories'];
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
    <?php echo Form::submit('Guardar',['class'=>'btn btn-primary']); ?>

    <?php echo Form::close(); ?>

<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/categories/createe.blade.php ENDPATH**/ ?>