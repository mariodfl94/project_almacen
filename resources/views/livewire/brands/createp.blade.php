{!! Form::open(['route'=>'livewire.brands.storep', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    


    {!! Form::label('brand', 'Nombre:', array('class' => 'subrayado')) !!} 
    {!! Form::text('brand',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('brand')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
<br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
