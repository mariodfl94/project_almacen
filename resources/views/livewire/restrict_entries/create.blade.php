{!! Form::open(['route' => 'livewire.restrictentrances.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}
{{--}}
{!! Form::label('cargo', 'Cargo:', ['class' => 'negrita']) !!}
{!! Form::select(
    'cargo',
    ['Secretaria' => 'Secretaria', 'Palero' => 'Palero', 'Carrero' => 'Carrero', 'Dinamitero' => 'Dinamitero','Compresorista' => 'Compresorista','Mecánico' => 'Mecánico','Soldador' => 'Soldador'],
    'Secretaria',
    ['class' => 'form-control', 'placeholder' => 'Seleccione Estado'],
) !!}--}}
{!! Form::label('cant_min', 'Cantidad mínima:', ['class' => 'subrayado']) !!}
{!! Form::number('cant_min', null, [
    'class' => 'form-control',
    'placeholder' => 'Cantidad mínima',
    'required' => 'required',
]) !!}
@error('cant_min')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('cant_max', 'Cantidad máxima:', ['class' => 'subrayado']) !!}
{!! Form::number('cant_max', null, [
    'class' => 'form-control',
    'placeholder' => 'Cantidad máxima',
    'required' => 'required',
]) !!}
@error('cant_max')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('article', 'Artículo:', ['class' => 'subrayado']) !!}
{!! Form::text('article', null, [
    'class' => 'form-control',
    'placeholder' => 'Artículo',
    'required' => 'required',
]) !!}
@error('article')
    <span class='text-danger'>{{ $message }}</span>
@enderror


{{--}}
{!! Form::label('cant_min', 'Cantidad Mínima:', ['class' => 'subrayado']) !!}
{!! Form::number('cant_min', null, [
    'class' => 'form-control',
    'placeholder' => 'Cantidad Mínima',
    'required' => 'required',
]) !!}
@error('cant_min')
    <span class='text-danger'>{{ $message }}</span>
@enderror--}}


{{--}}
{!! Form::label('cant_max', 'Cantidad Máxima:', ['class' => 'subrayado']) !!}
{!! Form::number('cant_max', null, [
    'class' => 'form-control',
    'placeholder' => 'Cantidad Máxima',
    'required' => 'required',
]) !!}
@error('cant_max')
    <span class='text-danger'>{{ $message }}</span>
@enderror
--}}



<br>
{!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
{!! Form::close() !!}








<!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    {!! Form::label('path', 'Selecciona una imagen:', ['class' => 'negrita']) !!}
    {!! Form::file('imagen', null, ['required' => 'true']) !!}
<BR> -->

<!--   <br> TEXTO GRANDE
    {!! Form::label('descripcion', 'Descripción:', ['class' => 'negrita']) !!}
    {{ Form::textarea('descripcion', null, ['placeholder' => 'Ingresa una descripción acá...', 'required' => 'required']) }}
 -->