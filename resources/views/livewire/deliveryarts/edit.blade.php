<div class="modal-body">

    <div class="card-header">
    Modificar Entrega
    </div>
    <div class="card-body">
        
{!! Form::model($tool, ['route' => ['livewire.deliveryarts.update', $tool], 'method' => 'put']) !!}

{!! Form::label('date_ent', 'fecha registro:', ['class' => 'negrita']) !!}
{!! Form::text('date_ent', null, [
    'class' => 'form-control',
    'placeholder' => 'fecha',
    'required' => 'required',
]) !!}
@error('date_ent')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('time', 'hora entrega :', ['class' => 'negrita']) !!}
{!! Form::text('time', null, [
    'class' => 'form-control',
    'placeholder' => 'hora entrega',
    'required' => 'required',
]) !!}
@error('time')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_user', 'usuario:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_user', $user, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de Almacen',
    'required' => 'required',
]) !!}
@error('id_user')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('id_article', 'Almacen:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_article', $article, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de Almacen',
    'required' => 'required',
]) !!}
@error('id_article')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('amount', 'cantidad:', ['class' => 'negrita']) !!}
{!! Form::text('amount', null, [
    'class' => 'form-control',
    'placeholder' => 'cantidad',
    'required' => 'required',
]) !!}
@error('amount')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('date_dev', 'fecha devolucion:', ['class' => 'negrita']) !!}
{!! Form::text('date_dev', null, [
    'class' => 'form-control',
    'placeholder' => 'fecha devolucion',
    'required' => 'required',
]) !!}
@error('date_dev')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
<br>
{{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...', 'required' => 'required']) }}


<br>
{!! Form::submit('Editar', ['class' => 'btn btn-primary']) !!}
{!! Form::close() !!}
    </div>
</div>
