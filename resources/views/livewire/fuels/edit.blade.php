


{!! Form::open(['route'=>'livewire.fuels.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    
<div class="form-row">
    <div class="form-group col-md-4">
    {!! Form::label('name', 'Nombre:', array('class' => 'negrita')) !!}
    {!! Form::text('name',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('name')
        <span class='text-danger'>{{ $message }}</span>
    @enderror
</div>
    <div class="form-group col-md-4">
    {!! Form::label('type', 'Tipo', array('class' => 'subrayado')) !!} 
    {!! Form::text('type',null,['class'=>'form-control', 'placeholder'=>'tipo', 'required' => 'required']) !!}
    @error('type')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
</div>
    <div class="form-group col-md-4">
    {!! Form::label('amount_t', 'Cantidad Maxima:', array('class' => 'subrayado')) !!} 
    {!! Form::text('amount_t',null,['class'=>'form-control', 'placeholder'=>'Cantidad Maxima', 'required' => 'required']) !!}
    @error('amount_t')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
</div>
 </div>

    {!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
    <br>
    {!! Form::textarea('description', null, ['id' => 'description', 'rows' => 4, 'cols' => 40, 'style' => 'resize:none']) !!}

    
    <br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}








    <!--   <br> PARA EXPLORAR ARCHIVOS
    <br>
    {!! Form::label('path', 'Selecciona una imagen:', array('class' => 'negrita')) !!}                          
    {!! Form::file('imagen',null, array('required' => 'true')) !!}
<BR> -->

 <!--   <br> TEXTO GRANDE
    {!! Form::label('descripcion', 'Descripción:', array('class' => 'negrita')) !!}
    {{ Form::textarea('descripcion', null, ['placeholder'=>'Ingresa una descripción acá...', 'required' => 'required']) }}
 -->

 