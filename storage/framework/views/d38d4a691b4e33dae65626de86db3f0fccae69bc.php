
<?php echo Form::open(['route'=>'livewire.deliveryarts.storee', 'method'=>'STORE', 'files' => true, 'role' => 'form']); ?>

<div class="form-row">
    <div class="form-group col-md-6">
    <?php echo Form::label('date_ent', 'fecha registro:', array('class' => 'negrita')); ?>

    <?php echo Form::date('date_ent',null,['class'=>'form-control', 'placeholder'=>'fecha', 'required' => 'required']); ?>

    <?php $__errorArgs = ['date_ent'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <span class='text-danger'><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>
    <div class="form-group col-md-6">
    <?php echo Form::label('time', 'hora entrega :', array('class' => 'negrita')); ?>

    <?php echo Form::time('time',null,['class'=>'form-control', 'placeholder'=>'hora entrega', 'required' => 'required']); ?>

    <?php $__errorArgs = ['time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <span class='text-danger'><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div></div>
    <div class="form-row">
        <div class="form-group col-md-4">
    <?php echo Form::label('id_user', 'usuario:', array('class' => 'negrita')); ?>

   <br> <?php echo Form::select('id_user',$user,[],['class'=>'form-control', 'placeholder'=>'Nombre de Usuario', 'required' => 'required']); ?>

    <?php $__errorArgs = ['id_user'];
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
        </div>
        <div class="form-group col-md-4">
<?php echo Form::label('id_article', 'Articulo:', array('class' => 'negrita')); ?>

<br> <?php echo Form::select('id_article',$article,[],['class'=>'form-control', 'placeholder'=>'Nombre de Articulo', 'required' => 'required']); ?>

 <?php $__errorArgs = ['id_article'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
 <span class='text-danger'><?php echo e($message); ?></span>
 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        </div>
        <div class="form-group col-md-4">

<?php echo Form::label('amount', 'cantidad:', array('class' => 'negrita')); ?>

<?php echo Form::number('amount',null,['class'=>'form-control', 'placeholder'=>'cantidad', 'required' => 'required']); ?>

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
        </div></div>

<?php echo Form::label('description', 'Descripción:', array('class' => 'negrita')); ?>

<br>
<?php echo e(Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...','cols' => 100, 'rows' =>5,  ])); ?>




<?php
  /*$my_checkbox_value = $request['admin'];

if($my_checkbox_value === 'yes'){ <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
*/?>
<?php echo Form::label('date_dev', 'fecha devolucion:', array('class' => 'negrita')); ?>

<?php echo Form::date('date_dev',null,['class'=>'form-control', 'placeholder'=>'fecha devolucion']); ?>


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

<?php /**PATH /home/familiar/Escritorio/ll/proy/resources/views/livewire/deliveryarts/createe.blade.php ENDPATH**/ ?>