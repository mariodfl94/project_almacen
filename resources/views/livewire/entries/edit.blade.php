{!! Form::label('date', 'fecha:', array('class' => 'negrita')) !!}
{!! Form::text('date',null,['class'=>'form-control', 'placeholder'=>'Nombre de date', 'required' => 'required']) !!}
@error('date')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('amount', 'Cantidad :', array('class' => 'subrayado')) !!} 
{!! Form::text('amount',null,['class'=>'form-control', 'placeholder'=>'cantidad', 'required' => 'required']) !!}
@error('amount')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_mineral', 'Mineral:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_mineral',$mineral,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
@error('id_mineral')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>  

{!! Form::label('id_almacen', 'Almacen:', array('class' => 'negrita')) !!}
<br> {!! Form::select('id_almacen',$store,['class'=>'form-control', 'placeholder'=>'Nombre de Almacen', 'required' => 'required']) !!}
@error('id_almacen')
<span class='text-danger'>{{ $message }}</span>
@enderror
<br>



{!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
<br>
{{ Form::textarea('description', null, ['placeholder'=>'Ingresa una descripción aqui...', 'required' => 'required']) }}


