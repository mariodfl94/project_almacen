{!! Form::open(['route' => 'livewire.shoppings.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}


{{--{!! Form::label('id_article', 'Articulo:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_article', $article, '',[
    'class' => 'form-control',
    'placeholder' => 'Articulo',
    'required' => 'required',
]) !!}
@error('id_article')
    <span class='text-danger'>{{ $message }}</span>
@enderror 

--}}
{!! Form::label('article', 'Producto:', ['class' => 'negrita']) !!}
{!! Form::text('article', null, ['class' => 'form-control', 'placeholder' => 'Producto', 'required' => 'required']) !!}
@error('article')
    <span class='text-danger'>{{ $message }}</span>
@enderror


{!! Form::label('date', 'fecha:', ['class' => 'negrita']) !!}
{!! Form::date('date', null, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de date',
    'required' => 'required',
]) !!}
@error('date')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('amount', 'Cantidad :', ['class' => 'subrayado']) !!}
{!! Form::number('amount', null, [
    'class' => 'form-control',
    'placeholder' => 'cantidad',
    'required' => 'required',
]) !!}
@error('amount')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('cost_un', 'Costo:  [Bs]', ['class' => 'subrayado']) !!}
{!! Form::number('cost_un', null, [
    'class' => 'form-control',
    'placeholder' => 'Costo',
    'required' => 'required',
]) !!}
@error('cost_un')
    <span class='text-danger'>{{ $message }}</span>
@enderror


{!! Form::label('id_provider', 'Proveedor:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_provider', $provider,'', [
    'class' => 'form-control',
    'placeholder' => 'Proveedor',
    'required' => 'required',
]) !!}
@error('id_provider')
    <span class='text-danger'>{{ $message }}</span>
@enderror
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
{{--/*[
    'id',
    'article',
    'date',
    'amount',
    'cost_un',
    'cost_to',
    'id_provider',
    'description',
]*/--}}