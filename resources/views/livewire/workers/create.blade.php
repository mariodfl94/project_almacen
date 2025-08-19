
<h3>AGREGAR TRABAJADOR</h3>

<div class="card" style="width: 18rem;">
    <div class="card-body">


{!! Form::open(['route'=>'livewire.workers.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
              
    {!! Form::label('ci', 'C.I.:', array('class' => 'negrita')) !!}
    {!! Form::text('ci',null,['class'=>'form-control', 'placeholder'=>'C.I.:', 'required' => 'required']) !!}
    @error('ci')
        <span class='text-danger'>{{ $message }}</span>
    @enderror
  
    {!! Form::label('name', 'Nombre:', array('class' => 'negrita')) !!}
    {!! Form::text('name',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('name')
        <span class='text-danger'>{{ $message }}</span>
    @enderror
   
    {!! Form::label('surname', 'Apellidos:', array('class' => 'negrita')) !!}
    {!! Form::text('surname',null,['class'=>'form-control', 'placeholder'=>'Apellidos', 'required' => 'required']) !!}
    @error('surname')
        <span class='text-danger'>{{ $message }}</span>
    @enderror


{!! Form::label('sueldo', 'sueldo:', array('class' => 'negrita')) !!}
{!! Form::text('sueldo',null,['class'=>'form-control', 'placeholder'=>'sueldo', 'required' => 'required']) !!}
@error('sueldo')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('cargo', 'cargo:', array('class' => 'negrita')) !!}
{!! Form::text('cargo',null,['class'=>'form-control', 'placeholder'=>'cargo', 'required' => 'required']) !!}
@error('cargo')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('comunity', 'comunidad:', array('class' => 'negrita')) !!}
{!! Form::text('comunity',null,['class'=>'form-control', 'placeholder'=>'comunidad', 'required' => 'required']) !!}
@error('comunity')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('address', 'direccion:', array('class' => 'negrita')) !!}
{!! Form::text('address',null,['class'=>'form-control', 'placeholder'=>'direccion', 'required' => 'required']) !!}
@error('address')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('contacts', 'Contacto:', array('class' => 'negrita')) !!}
{!! Form::text('contacts',null,['class'=>'form-control', 'placeholder'=>'Contacto', 'required' => 'required']) !!}
@error('contacts')
    <span class='text-danger'>{{ $message }}</span>
@enderror


    <br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}

   
        </div>
      </div>
    
