
<div class="form-row">
    <div class="form-group col-md-6">

        {!! Form::open([
            'route' => 'livewire.entrancearts.storef',
            'method' => 'STORE',
            'files' => true,
            'role' => 'form',
        ]) !!}

        {!! Form::label('date', 'fecha:', ['class' => 'negrita']) !!}
        {!! Form::date('date', null, ['class' => 'form-control', 'placeholder' => 'fecha', 'required' => 'required']) !!}
        @error('date')
            <span class='text-danger'>{{ $message }}</span>
        @enderror
    </div>
    <div class="form-group col-md-6">
        {!! Form::label('time', 'hora:', ['class' => 'negrita']) !!}
        {!! Form::time('time', null, ['class' => 'form-control', 'placeholder' => 'hora', 'required' => 'required']) !!}
        @error('time')
            <span class='text-danger'>{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6">
        {{-- ver area en datos --}}
        {!! Form::label('id_area', 'area:', ['class' => 'negrita']) !!}
        <br> {!! Form::select(
            'id_area',
            $area,
            [],
            ['class' => 'form-control', 'placeholder' => 'Nombre de area', 'required' => 'required'],
        ) !!}
        @error('id_area')
            <span class='text-danger'>{{ $message }}</span>
        @enderror
        <br>
    </div>
    <div class="form-group col-md-6">
        {!! Form::label('id_article', 'Articulo:', ['class' => 'negrita']) !!}
        <br> {!! Form::select(
            'id_article',
            $article,
            [],
            ['class' => 'form-control', 'placeholder' => 'Articulo', 'required' => 'required'],
        ) !!}
        @error('id_article')
            <span class='text-danger'>{{ $message }}</span>
        @enderror
    </div>
</div>

{!! Form::label('amount', 'cantidad:', ['class' => 'negrita']) !!}
{!! Form::number('amount', null, [
    'class' => 'form-control',
    'placeholder' => 'cantidad',
    'required' => 'required',
]) !!}
@error('amount')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>



{!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
<br>
{{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...', 'required' => 'required', 'rows' => '4', 'cols' => '50']) }}
<br>
{!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
{!! Form::close() !!}
