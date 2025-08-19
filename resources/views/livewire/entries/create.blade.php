{!! Form::open(['route' => 'livewire.entries.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}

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

{!! Form::label('id_mineral', 'Mineral:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_mineral', $mineral,'', [
    'class' => 'form-control',
    'placeholder' => 'Nombre de mineral',
    'required' => 'required',
]) !!}
@error('id_mineral')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>



{!! Form::label('id_area', 'Almacen:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_area', $area,'' ,[
    'class' => 'form-control',
    'placeholder' => 'Nombre de Almacen',
    'required' => 'required',
]) !!}
@error('id_area')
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
