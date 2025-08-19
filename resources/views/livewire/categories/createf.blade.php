{!! Form::open(['route'=>'livewire.categories.storef', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    

    {!! Form::label('categories', 'Nombre:', array('class' => 'subrayado')) !!} 
    {!! Form::text('categories',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('categories')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
<br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
