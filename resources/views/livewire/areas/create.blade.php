
{!! Form::open(['route'=>'livewire.areas.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    
    {!! Form::label('area', 'Nombre:', array('class' => 'negrita')) !!}
    {!! Form::text('area',null,['class'=>'form-control', 'placeholder'=>'Nombre de Area', 'required' => 'required']) !!}
    @error('area')
        <span class='text-danger'>{{ $message }}</span>
    @enderror

    {!! Form::label('cant_max', 'Cantidad maxima:', array('class' => 'subrayado')) !!} 
    {!! Form::number('cant_max',null,['class'=>'form-control', 'placeholder'=>'0.0', 'required' => 'required']) !!}
    @error('cant_max')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
    
    {!! Form::label('cant_total', 'Cantidad Total:', array('class' => 'subrayado')) !!} 
    {!! Form::number('cant_total',null,['class'=>'form-control', 'placeholder'=>'0.0', 'required' => 'required']) !!}
    @error('cant_total')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
 
 
   {!! Form::label('id_almacen', 'Almacen:', array('class' => 'negrita')) !!}
   <br> {!! Form::select('id_almacen',$store,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
    @error('id_almacen')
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
