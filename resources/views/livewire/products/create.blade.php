{!! Form::open(['route' => 'livewire.products.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}

{!! Form::label('name', 'Nombre:', ['class' => 'negrita']) !!}
{!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']) !!}
@error('name')
    <span class='text-danger'>{{ $message }}</span>
@enderror
{{--}}
{!! Form::label('price', 'Precio:', ['class' => 'negrita']) !!}
{!! Form::text('price', null, ['class' => 'form-control', 'placeholder' => 'Precio', 'required' => 'required']) !!}
@error('price')
    <span class='text-danger'>{{ $message }}</span>
@enderror--}}

{!! Form::label('stock', 'Stock:', ['class' => 'negrita']) !!}
{!! Form::number('stock', null, ['class' => 'form-control', 'placeholder' => 'Stock', 'required' => 'required']) !!}
@error('stock')
    <span class='text-danger'>{{ $message }}</span>
@enderror
{{--}}
{!! Form::label('cant_max', 'cant_max:', ['class' => 'negrita']) !!}
{!! Form::text('cant_max', null, [
    'class' => 'form-control',
    'placeholder' => 'cant_max',
    'required' => 'required',
]) !!}
@error('cant_max')
    <span class='text-danger'>{{ $message }}</span>
@enderror--}}

{!! Form::label('id_area', 'Area:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_area', $area, '',[
    'class' => 'form-control',
    'placeholder' => 'Nombre de Area',
    'required' => 'required',
]) !!}
@error('id_area')
    <span class='text-danger'>{{ $message }}</span>
@enderror

<br>
{!! Form::label('id_brand', 'Marca:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_brand', $brand,'', [
    'class' => 'form-control',
    'placeholder' => 'Marca',
    'required' => 'required',
]) !!}
@error('id_brand')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('id_category', 'Categoria:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_category', $category,'', [
    'class' => 'form-control',
    'placeholder' => 'Categoria',
    'required' => 'required',
]) !!}
@error('id_category')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>
<br>
{!! Form::label('status', 'Estado:', ['class' => 'negrita']) !!}
{!! Form::select(
    'status',
    ['Disponible' => 'Disponible', 'Reparación' => 'Reparación', 'Prestado' => 'Prestado', 'Baja' => 'Baja'],
    'Disponible',
    ['class' => 'form-control', 'placeholder' => 'Seleccione Estado'],
) !!}

@error('status')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('elaboration', 'Elaboración:', ['class' => 'negrita']) !!}
{!! Form::date('elaboration', null,['class' => 'form-control', 'placeholder' => 'Elaboración']) !!}

{!! Form::label('vencity', 'Vencimiento:', ['class' => 'negrita']) !!}
{!! Form::date('vencity', null,['class' => 'form-control', 'placeholder' => 'Vencimiento']) !!}

{{--}}
{!! Form::label('extend', 'extend:', ['class' => 'negrita']) !!}
{!! Form::text('extend', null, ['class' => 'form-control', 'placeholder' => 'extend', 'required' => 'required']) !!}
--}}

{!! Form::label('grupo', 'grupo:', ['class' => 'negrita']) !!}
{!! Form::text('grupo', null, ['class' => 'form-control', 'placeholder' => 'grupo']) !!}


{!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
<br>
{{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...']) }}


<br>
{!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
{!! Form::close() !!}
