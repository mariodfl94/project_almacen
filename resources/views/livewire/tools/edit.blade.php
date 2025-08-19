<div class="modal-body">

    <div class="card-header">
    Modificar Herramienta
    </div>
    <div class="card-body">



{!! Form::model($tool, ['route' => ['livewire.tools.update', $tool], 'method' => 'put']) !!}

{!! Form::label('name', 'Nombre:', ['class' => 'negrita']) !!}
{!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']) !!}
@error('name')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('price', 'Precio:', ['class' => 'negrita']) !!}
{!! Form::text('price', null, ['class' => 'form-control', 'placeholder' => 'Precio', 'required' => 'required']) !!}
@error('price')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('stock', 'Stock:', ['class' => 'negrita']) !!}
{!! Form::text('stock', null, ['class' => 'form-control', 'placeholder' => 'Stock', 'required' => 'required']) !!}
@error('stock')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('cant_max', 'cant_max:', ['class' => 'negrita']) !!}
{!! Form::text('cant_max', null, [
    'class' => 'form-control',
    'placeholder' => 'cant_max',
    'required' => 'required',
]) !!}
@error('cant_max')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_area', 'Area:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_area', $area, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de Area',
    'required' => 'required',
]) !!}
@error('id_area')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('status', 'Estado:', ['class' => 'negrita']) !!}
{!! Form::select(
    'status',
    [
        'Disponible' => 'Disponible',
        'Reparación' => 'Reparación',
        'Espera' => 'Espera',
        'Espera' => 'Espera',
        'Prestado' => 'Prestado',
        'Baja' => 'Baja',
    ],
    'Disponible',
    ['class' => 'form-control', 'placeholder' => 'Seleccione Estado'],
) !!}
@error('status')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>
{!! Form::label('id_brand', 'Marca:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_brand', $brand, [
    'class' => 'form-control',
    'placeholder' => 'Marca',
    'required' => 'required',
]) !!}
@error('id_brand')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('id_category', 'Categoria:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_category', $category, [
    'class' => 'form-control',
    'placeholder' => 'Categoria',
    'required' => 'required',
]) !!}
@error('id_category')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('medida', 'medida:', ['class' => 'negrita']) !!}
{!! Form::text('medida', null, ['class' => 'form-control', 'placeholder' => 'medida']) !!}


{!! Form::label('codigo', 'codigo:', ['class' => 'negrita']) !!}
{!! Form::text('codigo', null, ['class' => 'form-control', 'placeholder' => 'codigo', 'required' => 'required']) !!}
@error('codigo')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('material', 'material:', ['class' => 'negrita']) !!}
{!! Form::text('material', null, ['class' => 'form-control', 'placeholder' => 'material']) !!}


{!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
<br>
{{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...']) }}


        <br>

        <button type="submit" class="btn btn-primary">{{ __('Modificar') }}</button>
        {!! Form::close() !!}
    </div>
</div>


