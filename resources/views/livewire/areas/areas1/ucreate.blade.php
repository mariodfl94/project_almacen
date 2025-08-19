@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>Agregar area</h1>
@stop

@section('content')




    {!! Form::open([
        'route' => 'livewire.areasucontroller.store',
        'method' => 'STORE',
        'files' => true,
        'role' => 'form',
    ]) !!}

    {!! Form::label('area', 'Nombre:', ['class' => 'negrita']) !!}
    {!! Form::text('area', null, [
        'class' => 'form-control',
        'placeholder' => 'Nombre de Area',
        'required' => 'required',
    ]) !!}
    @error('area')
        <span class='text-danger'>{{ $message }}</span>
    @enderror

    {!! Form::label('cant_max', 'Cantidad maxima:', ['class' => 'subrayado']) !!}
    {!! Form::text('cant_max', null, ['class' => 'form-control', 'placeholder' => '0.0', 'required' => 'required']) !!}
    @error('cant_max')
        <span class='text-danger'>{{ $message }}</span>
    @enderror

    {!! Form::label('id_almacen', 'Almacen:', ['class' => 'negrita']) !!}
    <br> {!! Form::select('id_almacen', $store, [
        'class' => 'form-control',
        'placeholder' => 'Nombre de Almacen',
        'required' => 'required',
    ]) !!}
    @error('id_almacen')
        <span class='text-danger'>{{ $message }}</span>
    @enderror
    <br>
    {!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
    <br>
    {{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...', 'required' => 'required']) }}



    <!--   <br> PARA EXPLORAR ARCHIVOS
        <br>
        {!! Form::label('path', 'Selecciona una imagen:', ['class' => 'negrita']) !!}
        {!! Form::file('imagen', null, ['required' => 'true']) !!}
    <BR> -->

    <!--   <br> TEXTO GRANDE
        {!! Form::label('descripcion', 'Descripción:', ['class' => 'negrita']) !!}
        {{ Form::textarea('descripcion', null, ['placeholder' => 'Ingresa una descripción acá...', 'required' => 'required']) }}
     -->
    <br>
    {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
    {!! Form::close() !!}

@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    <script>
        console.log('Hi!');
    </script>
@stop
