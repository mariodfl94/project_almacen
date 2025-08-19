
<div class="modal-body">

    <div class="card-header">
     Modificar Marca
    </div>
    <div class="card-body">
        {!! Form::model($brand, ['route' => ['livewire.brands.update', $brand], 'method' => 'put']) !!}

        {!! Form::label('brand', 'Nombre:', ['class' => 'subrayado']) !!}
        {!! Form::text('brand', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']) !!}
        @error('brand')
            <span class='text-danger'>{{ $message }}</span>
        @enderror
<hr>
        <br>

        <button type="submit" class="btn btn-primary">{{ __('Modificar') }}</button>
        {!! Form::close() !!}
    </div>
</div>


