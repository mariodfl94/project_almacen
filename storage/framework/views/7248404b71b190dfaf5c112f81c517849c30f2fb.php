
<?php echo Form::open(['route'=>'livewire.areas.storet', 'method'=>'STORE', 'files' => true, 'role' => 'form']); ?>

    
    <?php echo Form::label('area', 'Nombre:', array('class' => 'negrita')); ?>

    <?php echo Form::text('area',null,['class'=>'form-control', 'placeholder'=>'Nombre de Area', 'required' => 'required']); ?>

    <?php $__errorArgs = ['area'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <span class='text-danger'><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <?php echo Form::label('cant_max', 'Cantidad maxima:', array('class' => 'subrayado')); ?> 
    <?php echo Form::text('cant_max',null,['class'=>'form-control', 'placeholder'=>'0.0', 'required' => 'required']); ?>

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
 
  
    <?php echo Form::label('description', 'Descripción:', array('class' => 'negrita')); ?>

    <br>
    <?php echo e(Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...', 'required' => 'required'])); ?>




    <!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    <?php echo Form::label('path', 'Selecciona una imagen:', array('class' => 'negrita')); ?>                          
    <?php echo Form::file('imagen',null, array('required' => 'true')); ?>

<BR> -->

 <!--   <br> TEXTO GRANDE
    <?php echo Form::label('descripcion', 'Descripción:', array('class' => 'negrita')); ?>

    <?php echo e(Form::textarea('descripcion', null, ['placeholder'=>'Ingresa una descripción acá...', 'required' => 'required'])); ?>

 -->
 <br>
    <?php echo Form::submit('Guardar',['class'=>'btn btn-primary']); ?>

    <?php echo Form::close(); ?>

<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/areas/createt.blade.php ENDPATH**/ ?>