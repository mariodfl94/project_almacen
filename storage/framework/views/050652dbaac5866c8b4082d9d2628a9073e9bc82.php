<?php echo Form::open(['route' => 'livewire.shoppings.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']); ?>

<?php echo Form::label('date_d[]', 'fecha:', ['class' => 'negrita']); ?>

<?php echo Form::date('date_d[]', null, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de date',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['date_d[]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
<?php echo Form::label('date_e[]', 'fecha:', ['class' => 'negrita']); ?>

<?php echo Form::date('date_e[]', null, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de date',
    'required' => 'required',
]); ?>

<?php $__errorArgs = ['date_e[]'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
<table id="shoppings" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Cantidad</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $shoppings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shopping): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <td><?php echo e($shopping->article); ?></td>
            <td> <?php
                $i = 0;
            ?>
                <select name="conservancy">
                    <?php while($i < $shopping->amount): ?>
                        <?php
                            $i++;
                        ?>
                        {
                        <option value="<?php echo e($i); ?>"><?php echo e($i); ?></option>

                        }
                    <?php endwhile; ?>
                </select>
            </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </tbody>
</table>*
<button type="submit" class="btn btn-primary" >
    Enviar
</button>
<?php echo Form::close(); ?>




<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/shoppings/form.blade.php ENDPATH**/ ?>