{{--}}
@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>mod area</h1>
@stop

@section('content')

@if(session('mensaje'))
<div class='alert alert-success'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif--}}

{!! Form::model($area,['route'=>['livewire.areas.update',$area],'method'=>'put']) !!}
    
{!! Form::label('area', 'Nombre:', array('class' => 'negrita')) !!}
{!! Form::text('area',null,['class'=>'form-control', 'placeholder'=>'Nombre de Area', 'required' => 'required']) !!}
@error('area')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('cant_max', 'Cantidad maxima:', array('class' => 'subrayado')) !!} 
{!! Form::text('cant_max',null,['class'=>'form-control', 'placeholder'=>'0.0', 'required' => 'required']) !!}
@error('cant_max')
<span class='text-danger'>{{ $message }}</span>
@enderror

º  {!! Form::label('id_almacen', 'Almacen:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_almacen',$store,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
@error('id_almacen')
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
{!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
{!! Form::close() !!}
 {{--}}
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop--}}