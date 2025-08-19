

<div class="modal-body">

    <div class="card-header">
    Modificar Categoria
    </div>
    <div class="card-body">
        <?php echo Form::model($category, ['route' => ['livewire.categories.update', $category], 'method' => 'put']); ?>


        <?php echo Form::label('categories', 'Nombre:', ['class' => 'subrayado']); ?>

        <?php echo Form::text('categories', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']); ?>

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
<hr>
        <br>

        <button type="submit" class="btn btn-primary"><?php echo e(__('Modificar')); ?></button>
        <?php echo Form::close(); ?>

    </div>
</div><?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/categories/edit.blade.php ENDPATH**/ ?>