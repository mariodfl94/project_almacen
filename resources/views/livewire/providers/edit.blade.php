
@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>Agregar Proveedor</h1>
@stop

@section('content')




{!! Form::model($provider,['route'=>['livewire.providers.update',$provider],'method'=>'put']) !!}
   
    {!! Form::label('name', 'Nombre:', array('class' => 'negrita')) !!}
    {!! Form::text('name',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('name')
        <span class='text-danger'>{{ $message }}</span>
    @enderror

    {!! Form::label('nit', 'N.I.T.:', array('class' => 'subrayado')) !!} 
    {!! Form::text('nit',null,['class'=>'form-control', 'placeholder'=>'N.I.T.', 'required' => 'required']) !!}
    @error('nit')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
 
    {!! Form::label('address', 'Direccion:', array('class' => 'subrayado')) !!} 
    {!! Form::text('address',null,['class'=>'form-control', 'placeholder'=>'Direccion', 'required' => 'required']) !!}
    @error('address')
    <span class='text-danger'>{{ $message }}</span>
    @enderror

    {!! Form::label('cell', 'Contacto:', array('class' => 'subrayado')) !!} 
    {!! Form::text('cell',null,['class'=>'form-control', 'placeholder'=>'Contacto', 'required' => 'required']) !!}
    @error('cell')
    <span class='text-danger'>{{ $message }}</span>
    @enderror


    {!! Form::label('region', 'Localidad:', array('class' => 'subrayado')) !!} 
    {!! Form::text('region',null,['class'=>'form-control', 'placeholder'=>'Localidad', 'required' => 'required']) !!}
    @error('region')
    <span class='text-danger'>{{ $message }}</span>
    @enderror


    {!! Form::label('estatus', 'Estado:', array('class' => 'subrayado')) !!} 
     {!! Form::select('estatus',['Activo' => 'Activo','No existente'=>'No existente'],'activo',['class'=>'form-control','placeholder'=>'Seleccione Estado']) !!}
    @error('estatus')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
   

    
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