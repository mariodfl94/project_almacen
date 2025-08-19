ñlkñk
@extends('adminlte::page')

@section('title', 'PRINCIPAL')

@section('content_header')
    <h1>Principal</h1>
@stop



@section('content')


@section('content')

@if(session('mensaje'))
<div class='alert alert-danger'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif











<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <a href="{{ route('livewire.areas.create') }}" class="btn-btn-primary"> nuevo</a>
    </div>
  </div>
</div>


  @foreach($areas as $area)
  <div class="card text-white bg-warning mb-3" style="width: 80rem;" >
    <div class="card-body" >
  <table id="areas" style="width:100%">

    <tbody>   
       
          <tr>
          <td>
           <h3>Nombre: {{ $area->area }}</h3><br>
           <h5>Cantidad maxima:     {{ $area->cant_max}}</h5>
            
            <h5>Nombre Almacen:  {{ $area->name }}</h5>
            <h5> Descripcion:  {{ $area->description }} </h5>
          </td>
          <td>
            IBSERTE GRAFICA AQUI<br>
          </td>
          <td>
            
          </td>
            <td>
            <a href="{{ route('livewire.areas.edit', $area)}}" class='btn btn-primary btn-xs'>modificar</a>
      <form action="{{ route('livewire.areas.destroy',$area)}}"method="POST">
          @method('delete')
          @csrf
          <input type="submit" value="Eliminar" class="btn btn-danger btn-xs" onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >
        
          </td>
          </tr>
              
      </tbody>
    </table>   </div>
  </div>
      @endforeach
 

@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">

    @stop

@section('js')

    
      @endsection
