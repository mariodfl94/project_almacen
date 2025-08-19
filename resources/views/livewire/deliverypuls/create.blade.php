978445
@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>Agregar area</h1>
@stop

@section('content')




{!! Form::open(['route'=>'livewire.deliverypuls.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    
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

{!! Form::label('id_article', 'Articulo:', array('class' => 'negrita')) !!}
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
 
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop