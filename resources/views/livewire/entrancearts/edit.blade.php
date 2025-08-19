
@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>Agregar Proveedor</h1>
@stop

@section('content')




{!! Form::model($entranceart,['route'=>['livewire.entrancearts.update',$entranceart],'method'=>'put']) !!}
   
{!! Form::label('date', 'fecha:', array('class' => 'negrita')) !!}
{!! Form::text('date',null,['class'=>'form-control', 'placeholder'=>'fecha', 'required' => 'required']) !!}
@error('date')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('time', 'tiempo:', array('class' => 'negrita')) !!}
{!! Form::text('time',null,['class'=>'form-control', 'placeholder'=>'tiempo', 'required' => 'required']) !!}
@error('time')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('amount', 'cantidad:', array('class' => 'negrita')) !!}
{!! Form::text('amount',null,['class'=>'form-control', 'placeholder'=>'cantidad', 'required' => 'required']) !!}
@error('amount')
    <span class='text-danger'>{{ $message }}</span>
@enderror


{!! Form::label('id_area', 'area:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_area',$area,['class'=>'form-control', 'placeholder'=>'Nombre de area', 'required' => 'required']) !!}
@error('id_area')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('id_article', 'Articulo:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_article',$article,['class'=>'form-control', 'placeholder'=>'Articulo', 'required' => 'required']) !!}
@error('id_article')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>
{!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
<br>
{{ Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...', 'required' => 'required']) }}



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


<br>
{!! Form::submit('Editar',['class'=>'btn btn-primary']) !!}
{!! Form::close() !!}








    <!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    {!! Form::label('path', 'Selecciona una imagen:', array('class' => 'negrita')) !!}                          
    {!! Form::file('imagen',null, array('required' => 'true')) !!}
<BR> -->

 <!--   <br> TEXTO GRANDE
    {!! Form::label('descripcion', 'Descripción:', array('class' => 'negrita')) !!}
    {{ Form::textarea('descripcion', null, ['placeholder'=>'Ingresa una descripción acá...', 'required' => 'required']) }}
 -->

 
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop