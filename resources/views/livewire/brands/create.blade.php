{!! Form::open(['route'=>'livewire.brands.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    


    {!! Form::label('brand', 'Nombre:', array('class' => 'subrayado')) !!} 
    {!! Form::text('brand',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('brand')
    <span class='text-danger'>{{ $message }}</span>
    @enderror

    {{--{!! Form::label('area', 'Area:', array('class' => 'subrayado')) !!} 
    {!! Form::select('area',['Herramientas' => 'Herramientas','Alimentos'=>'Alimentos','Combustible'=>'Combustible','Explosivos'=>'Explosivos'],'Herramientas',['class'=>'form-control','placeholder'=>'Seleccione area']) !!}
    @error('area')
    <span class='text-danger'>{{ $message }}</span>
    @enderror--}}



<br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
