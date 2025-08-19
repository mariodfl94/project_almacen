


{!! Form::model($dev,['route'=>['livewire.devs.update',$dev],'method'=>'put']) !!}
    
{!! Form::label('date_dev', 'Fecha de devolución:', array('class' => 'subrayado')) !!} 
{!! Form::date('date_dev',null,['class'=>'form-control', 'placeholder'=>'Fecha de devolución', 'required' => 'required']) !!}
@error('date_dev')
<span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('description', 'Descripción:', array('class' => 'subrayado')) !!} 
{!! Form::text('description',null,['class'=>'form-control', 'placeholder'=>'Descripción', 'required' => 'required']) !!}
@error('description')
<span class='text-danger'>{{ $message }}</span>
@enderror

 <br>
    {!! Form::submit('Editar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}