
@extends('adminlte::page')

@section('title', 'PRINCIPAL')
@section('content_header')
    <h1>Agregar Proveedor</h1>
@stop

@section('content')




{!! Form::model($shopping,['route'=>['livewire.shoppings.update',$shopping],'method'=>'put']) !!}
   
{!! Form::label('date', 'fecha:', array('class' => 'negrita')) !!}
{!! Form::text('date',null,['class'=>'form-control', 'placeholder'=>'Nombre de date', 'required' => 'required']) !!}
@error('date')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('amount', 'Cantidad :', array('class' => 'subrayado')) !!} 
{!! Form::text('amount',null,['class'=>'form-control', 'placeholder'=>'cantidad', 'required' => 'required']) !!}
@error('amount')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('price_un', 'Precio unitario :', array('class' => 'subrayado')) !!} 
{!! Form::text('price_un',null,['class'=>'form-control', 'placeholder'=>'precio unitario', 'required' => 'required']) !!}
@error('price_un')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('price_to', 'Precio total :', array('class' => 'subrayado')) !!} 
{!! Form::text('price_to',null,['class'=>'form-control', 'placeholder'=>'Precio Total', 'required' => 'required']) !!}
@error('price_to')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_article', 'Articulo:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_article',$article,['class'=>'form-control', 'placeholder'=>'Articulo', 'required' => 'required']) !!}
@error('id_article')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_provider', 'Proveedor:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_provider',$provider,['class'=>'form-control', 'placeholder'=>'Proveedor', 'required' => 'required']) !!}
 @error('id_provider')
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