
{!! Form::open(['route'=>'livewire.deliveryarts.storee', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
<div class="form-row">
    <div class="form-group col-md-6">
    {!! Form::label('date_ent', 'fecha registro:', array('class' => 'negrita')) !!}
    {!! Form::date('date_ent',null,['class'=>'form-control', 'placeholder'=>'fecha', 'required' => 'required']) !!}
    @error('date_ent')
        <span class='text-danger'>{{ $message }}</span>
    @enderror
    </div>
    <div class="form-group col-md-6">
    {!! Form::label('time', 'hora entrega :', array('class' => 'negrita')) !!}
    {!! Form::time('time',null,['class'=>'form-control', 'placeholder'=>'hora entrega', 'required' => 'required']) !!}
    @error('time')
        <span class='text-danger'>{{ $message }}</span>
    @enderror
    </div></div>
    <div class="form-row">
        <div class="form-group col-md-4">
    {!! Form::label('id_user', 'usuario:', array('class' => 'negrita')) !!}
   <br> {!! Form::select('id_user',$user,[],['class'=>'form-control', 'placeholder'=>'Nombre de Usuario', 'required' => 'required']) !!}
    @error('id_user')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
<br>
        </div>
        <div class="form-group col-md-4">
{!! Form::label('id_article', 'Articulo:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_article',$article,[],['class'=>'form-control', 'placeholder'=>'Nombre de Articulo', 'required' => 'required']) !!}
 @error('id_article')
 <span class='text-danger'>{{ $message }}</span>
 @enderror

        </div>
        <div class="form-group col-md-4">

{!! Form::label('amount', 'cantidad:', array('class' => 'negrita')) !!}
{!! Form::number('amount',null,['class'=>'form-control', 'placeholder'=>'cantidad', 'required' => 'required']) !!}
@error('amount')
    <span class='text-danger'>{{ $message }}</span>
@enderror
        </div></div>

{!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
<br>
{{ Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...','cols' => 100, 'rows' =>5,  ]) }}


{{--<center><h3>{!! Form::label('amount', 'Retornable?', array('class' => 'negrita')) !!}
{{ Form::checkbox('admin', 'yes', false) }}</h3></center>
<br>
--}}
<?php
  /*$my_checkbox_value = $request['admin'];

if($my_checkbox_value === 'yes'){ <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault">
*/?>
{!! Form::label('date_dev', 'fecha devolucion:', array('class' => 'negrita')) !!}
{!! Form::date('date_dev',null,['class'=>'form-control', 'placeholder'=>'fecha devolucion']) !!}

    <!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    {!! Form::label('path', 'Selecciona una imagen:', array('class' => 'negrita')) !!}                          
    {!! Form::file('imagen',null, array('required' => 'true')) !!}
<BR> -->

 <!--   <br> TEXTO GRANDE
    {!! Form::label('descripcion', 'Descripción:', array('class' => 'negrita')) !!}
    {{ Form::textarea('descripcion', null, ['placeholder'=>'Ingresa una descripción acá...', 'required' => 'required']) }}
 -->
 <br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
