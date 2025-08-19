
{!! Form::model($driver,['route'=>['livewire.drivers.update',$driver],'method'=>'put']) !!}
    
{!! Form::label('ci', 'C.I.:', array('class' => 'negrita')) !!}
{!! Form::text('ci',null,['class'=>'form-control', 'placeholder'=>'C.I.', 'required' => 'required']) !!}
@error('ci')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('name', 'Nombre:', array('class' => 'subrayado')) !!} 
{!! Form::text('name',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
@error('name')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('lastname', 'Apellidos:', array('class' => 'subrayado')) !!} 
{!! Form::text('lastname',null,['class'=>'form-control', 'placeholder'=>'Apelllidos', 'required' => 'required']) !!}
@error('lastname')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('address', 'Direccion:', array('class' => 'subrayado')) !!} 
{!! Form::text('address',null,['class'=>'form-control', 'placeholder'=>'Direccion', 'required' => 'required']) !!}
@error('address')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('phone', 'Contacto:', array('class' => 'subrayado')) !!} 
{!! Form::text('phone',null,['class'=>'form-control', 'placeholder'=>'Contacto', 'required' => 'required']) !!}
@error('phone')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('salary', 'Salario:', array('class' => 'subrayado')) !!} 
{!! Form::text('salary',null,['class'=>'form-control', 'placeholder'=>'Salario', 'required' => 'required']) !!}
@error('salary')
<span class='text-danger'>{{ $message }}</span>
@enderror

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
    {!! Form::submit('Editar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
 
