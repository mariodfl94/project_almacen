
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
@endif

{!! Form::model($deliverypul,['route'=>['livewire.deliverypuls.update',$deliverypul],'method'=>'put']) !!}
    
{!! Form::label('date_ent', 'fecha registro:', array('class' => 'negrita')) !!}
{!! Form::text('date_ent',null,['class'=>'form-control', 'placeholder'=>'fecha', 'required' => 'required']) !!}
@error('date_ent')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('time', 'hora entrega :', array('class' => 'negrita')) !!}
{!! Form::text('time',null,['class'=>'form-control', 'placeholder'=>'hora entrega', 'required' => 'required']) !!}
@error('time')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_user', 'usuario:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_user',$user,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
@error('id_user')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('id_article', 'Almacen:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_article',$article,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
@error('id_article')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('amount', 'cantidad:', array('class' => 'negrita')) !!}
{!! Form::text('amount',null,['class'=>'form-control', 'placeholder'=>'cantidad', 'required' => 'required']) !!}
@error('amount')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('date_dev', 'fecha devolucion:', array('class' => 'negrita')) !!}
{!! Form::text('date_dev',null,['class'=>'form-control', 'placeholder'=>'fecha devolucion', 'required' => 'required']) !!}
@error('date_dev')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
<br>
{{ Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...', 'required' => 'required']) }}


 <br>
    {!! Form::submit('Editar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
 
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop