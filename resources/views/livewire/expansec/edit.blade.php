
@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>mod </h1>
@stop

@section('content')

@if(session('mensaje'))
<div class='alert alert-success'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif

{!! Form::model($driver,['route'=>['livewire.expansec.update',$driver],'method'=>'put']) !!}


{!! Form::label('date', 'fecha:', array('class' => 'negrita')) !!}
{!! Form::text('date',null,['class'=>'form-control', 'placeholder'=>'Fecha', 'required' => 'required']) !!}
@error('date')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('use', 'Uso :', array('class' => 'subrayado')) !!} 
{!! Form::text('use',null,['class'=>'form-control', 'placeholder'=>'Uso', 'required' => 'required']) !!}
@error('use')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('destiny', 'Destino :', array('class' => 'subrayado')) !!} 
{!! Form::text('destiny',null,['class'=>'form-control', 'placeholder'=>'Destino', 'required' => 'required']) !!}
@error('destiny')
<span class='text-danger'>{{ $message }}</span>
@enderror


{!! Form::label('amount', 'cantidad :', array('class' => 'subrayado')) !!} 
{!! Form::text('amount',null,['class'=>'form-control', 'placeholder'=>'Cantidad', 'required' => 'required']) !!}
@error('amount')
<span class='text-danger'>{{ $message }}</span>
@enderror




{!! Form::label('id_fuel', 'Combustible:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_fuel',$fuel,['class'=>'form-control', 'placeholder'=>'Combustible', 'required' => 'required']) !!}
@error('id_fuel')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>
{!! Form::label('id_user', 'usuario:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_user',$user,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
@error('id_user')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>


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