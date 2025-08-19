
@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>Agregar Proveedor</h1>
@stop

@section('content')




{!! Form::model($mineral,['route'=>['livewire.minerals.update',$mineral],'method'=>'put']) !!}
   
{!! Form::label('name', 'Nombre:', array('class' => 'negrita')) !!}
{!! Form::text('name',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
@error('name')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('sigla', 'Sigla', array('class' => 'subrayado')) !!} 
{!! Form::text('sigla',null,['class'=>'form-control', 'placeholder'=>'Sigla', 'required' => 'required']) !!}
@error('sigla')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('color', 'Color:', array('class' => 'subrayado')) !!} 
{!! Form::text('color',null,['class'=>'form-control', 'placeholder'=>'Color', 'required' => 'required']) !!}
@error('color')
<span class='text-danger'>{{ $message }}</span>
@enderror

<br>
{!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
<br>
{{ Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...', 'required' => 'required']) }}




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