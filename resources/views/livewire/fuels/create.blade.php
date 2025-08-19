
{!! Form::open(['route' => 'livewire.fuels.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}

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

{!! Form::label('cant_max', 'cant_max:', ['class' => 'negrita']) !!}
{!! Form::number('cant_max', null, [
    'class' => 'form-control',
    'placeholder' => 'cant_max',
    'required' => 'required',
]) !!}
@error('cant_max')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_area', 'Area:', ['class' => 'negrita']) !!}
{!! Form::select('id_area', $areas, '',[
    'class' => 'form-control',
    'placeholder' => 'Nombre de Area',
    'required' => 'required',
]) !!}
@error('id_area')
    <span class='text-danger'>{{ $message }}</span>
@enderror
{{--<br>
{!! Form::label('Estado', 'Estado:', ['class' => 'negrita']) !!}
{!! Form::select('status',['Disponible' => 'Disponible','Reparación'=>'Reparación','Espera'=>'Espera','Prestado'=>'Prestado','Baja'=>'Baja'],'Disponible',['class'=>'form-control','placeholder'=>'Seleccione Estado']) !!}

@error('status')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>--}}
{!! Form::label('id_brand', 'Marca:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_brand', $brands, '',[
    'class' => 'form-control',
    'placeholder' => 'Marca',
    'required' => 'required',
]) !!}
@error('id_brand')
    <span class='text-danger'>{{ $message }}</span>
@enderror


{!! Form::label('id_category', 'Categoria:', ['class' => 'negrita']) !!}
{!! Form::select('id_category', $categories, '',[
    'class' => 'form-control',
    'placeholder' => 'Categoria',
    'required' => 'required',
]) !!}
@error('id_category')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>
{!! Form::label('Unidad', 'Unidad:', ['class' => 'negrita']) !!}
{!! Form::text('unidad', null, ['class' => 'form-control', 'placeholder' => 'Unidad']) !!}


{!! Form::label('Uso', 'use:', ['class' => 'negrita']) !!}
{!! Form::text('use', null, ['class' => 'form-control', 'placeholder' => 'Uso', 'required' => 'required']) !!}
@error('use')
    <span class='text-danger'>{{ $message }}</span>
@enderror


{!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
<br>
{{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...']) }}


{!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
{!! Form::close() !!}
