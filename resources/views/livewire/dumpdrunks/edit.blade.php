


{!! Form::model($dumpdrunk,['route'=>['livewire.dumpdrunks.update',$dumpdrunk],'method'=>'put']) !!}
    

{!! Form::label('plate', 'Nombre:', array('class' => 'negrita')) !!}
{!! Form::text('plate',null,['class'=>'form-control', 'placeholder'=>'Nombre de placa', 'required' => 'required']) !!}
@error('plate')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('brand', 'Marca', array('class' => 'subrayado')) !!} 
{!! Form::text('brand',null,['class'=>'form-control', 'placeholder'=>'Marca', 'required' => 'required']) !!}
@error('brand')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('color', 'color', array('class' => 'subrayado')) !!} 
{!! Form::text('color',null,['class'=>'form-control', 'placeholder'=>'color', 'required' => 'required']) !!}
@error('color')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('model', 'Modelo', array('class' => 'subrayado')) !!} 
{!! Form::text('model',null,['class'=>'form-control', 'placeholder'=>'Modelo', 'required' => 'required']) !!}
@error('model')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('capacity', 'Capacidad', array('class' => 'subrayado')) !!} 
{!! Form::text('capacity',null,['class'=>'form-control', 'placeholder'=>'Capacidad', 'required' => 'required']) !!}
@error('capacity')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_chofer', 'Chofer:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_chofer',$driver,['class'=>'form-control', 'placeholder'=>'Nombre de Chofer', 'required' => 'required']) !!}
@error('id_chofer')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>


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
