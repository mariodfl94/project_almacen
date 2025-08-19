
<div class="modal-body">

    <div class="card-header">
     Modificar Marca
    </div>
    <div class="card-body">
        <?php echo Form::model($brand, ['route' => ['livewire.brands.update', $brand], 'method' => 'put']); ?>


        <?php echo Form::label('brand', 'Nombre:', ['class' => 'subrayado']); ?>

        <?php echo Form::text('brand', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']); ?>

        <?php $__errorArgs = ['brand'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <span class='text-danger'><?php echo e($message); ?></span>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
<hr>
        <br>

        <button type="submit" class="btn btn-primary"><?php echo e(__('Modificar')); ?></button>
        <?php echo Form::close(); ?>

    </div>
</div>


<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/brands/edit.blade.php ENDPATH**/ ?>