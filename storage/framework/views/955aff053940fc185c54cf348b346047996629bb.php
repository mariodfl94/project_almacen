


<?php echo Form::open(['route'=>'livewire.providers.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']); ?>

    
    <?php echo Form::label('name', 'Nombre:', array('class' => 'negrita')); ?>

    <?php echo Form::text('name',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']); ?>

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

    <?php echo Form::label('nit', 'N.I.T.:', array('class' => 'subrayado')); ?> 
    <?php echo Form::number('nit',null,['class'=>'form-control', 'placeholder'=>'N.I.T.', 'required' => 'required']); ?>

    <?php $__errorArgs = ['nit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
 
    <?php echo Form::label('address', 'Direccion:', array('class' => 'subrayado')); ?> 
    <?php echo Form::text('address',null,['class'=>'form-control', 'placeholder'=>'Direccion', 'required' => 'required']); ?>

    <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <?php echo Form::label('cell', 'Contacto:', array('class' => 'subrayado')); ?> 
    <?php echo Form::number('cell',null,['class'=>'form-control', 'placeholder'=>'Contacto', 'required' => 'required']); ?>

    <?php $__errorArgs = ['cell'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


    <?php echo Form::label('region', 'Localidad:', array('class' => 'subrayado')); ?> 
    <?php echo Form::text('region',null,['class'=>'form-control', 'placeholder'=>'Localidad', 'required' => 'required']); ?>

    <?php $__errorArgs = ['region'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <span class='text-danger'><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>


    <?php echo Form::label('estatus', 'Estado:', array('class' => 'subrayado')); ?> 
     <?php echo Form::select('estatus',['Activo' => 'Activo','No existente'=>'No existente'],'activo',['class'=>'form-control','placeholder'=>'Seleccione Estado']); ?>

    <?php $__errorArgs = ['estatus'];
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









    <!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    <?php echo Form::label('path', 'Selecciona una imagen:', array('class' => 'negrita')); ?>                          
    <?php echo Form::file('imagen',null, array('required' => 'true')); ?>

<BR> -->

 <!--   <br> TEXTO GRANDE
    <?php echo Form::label('descripcion', 'Descripción:', array('class' => 'negrita')); ?>

    <?php echo e(Form::textarea('descripcion', null, ['placeholder'=>'Ingresa una descripción acá...', 'required' => 'required'])); ?>

 -->



<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/providers/create.blade.php ENDPATH**/ ?>