{{--todo esto es form en linea}}
{!! Form::model($category,['route'=>['livewire.categories.update',$category],'method'=>'put']) !!}
  

    {!! Form::label('categories', 'Nombre:', array('class' => 'subrayado')) !!} 
    {!! Form::text('categories',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('categories')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
<br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
--}}

<div class="modal-body">

    <div class="card-header">
    Modificar Categoria
    </div>
    <div class="card-body">
        {!! Form::model($category, ['route' => ['livewire.categories.update', $category], 'method' => 'put']) !!}

        {!! Form::label('categories', 'Nombre:', ['class' => 'subrayado']) !!}
        {!! Form::text('categories', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']) !!}
        @error('categories')
            <span class='text-danger'>{{ $message }}</span>
        @enderror
<hr>
        <br>

        <button type="submit" class="btn btn-primary">{{ __('Modificar') }}</button>
        {!! Form::close() !!}
    </div>
</div>