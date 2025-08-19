


{!! Form::open(['route'=>'livewire.expansec.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    
    {!! Form::label('date', 'fecha:', array('class' => 'negrita')) !!}
    {!! Form::text('date',null,['class'=>'form-control', 'placeholder'=>'Fecha', 'required' => 'required']) !!}
    @error('date')
        <span class='text-danger'>{{ $message }}</span>
    @enderror

    {!! Form::label('use', 'Uso :', array('class' => 'subrayado')) !!} 
    {!! Form::text('use',null,['class'=>'form-control', 'placeholder'=>'Uso', 'required' => 'required']) !!}
    @error('use')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
 
    {!! Form::label('destiny', 'Destino :', array('class' => 'subrayado')) !!} 
    {!! Form::text('destiny',null,['class'=>'form-control', 'placeholder'=>'Destino', 'required' => 'required']) !!}
    @error('destiny')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
 

    {!! Form::label('amount', 'cantidad :', array('class' => 'subrayado')) !!} 
    {!! Form::text('amount',null,['class'=>'form-control', 'placeholder'=>'Cantidad', 'required' => 'required']) !!}
    @error('amount')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
 


 
{!! Form::label('id_fuel', 'Combustible:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_fuel',$fuel,['class'=>'form-control', 'placeholder'=>'Combustible', 'required' => 'required']) !!}
 @error('id_fuel')
 <span class='text-danger'>{{ $message }}</span>
 @enderror
<br>
{!! Form::label('id_user', 'usuario:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_user',$user,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
 @error('id_user')
 <span class='text-danger'>{{ $message }}</span>
 @enderror
<br>


    {!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
    <br>
    {{ Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...', 'required' => 'required']) }}



    <!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    {!! Form::label('path', 'Selecciona una imagen:', array('class' => 'negrita')) !!}                          
    {!! Form::file('imagen',null, array('required' => 'true')) !!}
<BR> -->

 <!--   <br> TEXTO GRANDE
    {!! Form::label('descripcion', 'Descripción:', array('class' => 'negrita')) !!}
    {{ Form::textarea('descripcion', null, ['placeholder'=>'Ingresa una descripción acá...', 'required' => 'required']) }}
 -->
 <br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
 

