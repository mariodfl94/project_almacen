{!! Form::open(['route' => 'livewire.exits.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}

{!! Form::label('date', 'Fecha:', ['class' => 'negrita']) !!}
{!! Form::date('date', null, ['class' => 'form-control', 'placeholder' => 'Fecha', 'required' => 'required']) !!}
@error('date')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('amount', 'Cantidad', ['class' => 'subrayado']) !!}
{!! Form::number('amount', null, [
    'class' => 'form-control',
    'placeholder' => 'Cantidad',
    'required' => 'required',
]) !!}
@error('amount')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('destiny', 'Destino', ['class' => 'subrayado']) !!}
{!! Form::text('destiny', null, [
    'class' => 'form-control',
    'placeholder' => 'Destino',
    'required' => 'required',
]) !!}
@error('destiny')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>
{!! Form::label('id_area', 'area:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_area',  $area,'', [
    'class' => 'form-control',
    'placeholder' => 'Areas',
    'required' => 'required',
]) !!}
@error('id_area')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>


{!! Form::label('id_volqueta', 'Volqueta:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_volqueta', $dumpdrunk, '',[
    'class' => 'form-control',
    'placeholder' => 'Volqueta',
    'required' => 'required',
]) !!}
@error('id_volqueta')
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
