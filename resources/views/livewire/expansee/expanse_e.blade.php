


@extends('adminlte::page')

@section('title', 'Entrega')

@section('content_header')
    <h1>Entrega a usuario</h1>
@stop


@section('content')
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
    <li class="nav-item">
        <a  href="{{ route('livewire.explosives.index')}}"  class="nav-link" href="#">Explosivos</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.expansee.index')}}" class="nav-link disabled" >Entradas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.expansee.index')}}" class="nav-link" >Salidas</a>
      </li>
          
    </ul>
  </div>
</nav>


@if(session('mensaje'))
<div class='alert alert-danger'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif




    


<div class="card">
  <div class="card-body">

    <p>
<button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span> 
    Nuevo
  </button>


    <a href="{{route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>	
    <a href="{{route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>
    <a href="{{route('livewire.tools.create') }}" class="btn btn-danger" role="button" aria-disabled="true"><span class="far fa-file-pdf"></span> Exportar Pdf</a>
    </p>
<hr/>

<div class="collapse" id="collapseExample">
  <div class="card card-body">
    @include('livewire.expansee.create')
  </div>
</div>




<div class="card">
    <div class="card-body">
  
  
      
        @can('livewire.expansee.create')
      <a href="{{ route('livewire.expansee.create') }}" class="btn btn-primary"> Agregar</a>
      @endcan
       
  
  <br>
  <table id="expsss" class="table table-striped" style="width:100%">
    <thead>
     
       
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Uso</th>
            <th>Destino</th>
            <th>Cantidad</th>
            <th>Combustible</th>
            <th>Usuario</th>
            <th>descripcion</th>
            @can('livewire.expansee.edit')
            <th>Modificar</th>
            @endcan
            @can('livewire.expansee.destroy')
            <th>Eliminar</th>
            @endcan
        </tr>
      </thead>
    <tbody>
    @foreach($explosive as $exps)
        <tr>
            <th>{{ $exps->id }}</th>
            <td>{{ $exps->date }}</td>
            <td>{{ $exps->use}}</td>
            <td>{{ $exps->destiny}}</td>
            <td>{{ $exps->amount}}</td>
            <td>{{ $exps->id_fuel}}</td>
            <td>{{ $exps->id_user}}</td>
            <td>{{ $exps->description }} </td>
          @can('livewire.expansee.edit')
            <td><a href="" class='btn btn-primary btn-xs'>modificar</a>
           
            </td>
            @endcan
            @can('livewire.expansee.destroy')
            <td> <form action=""method="POST">
            @method('delete')
            @csrf
            <input type="submit" value="Eliminar" class="btn btn-danger btn-xs" onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >
            </td>  
            @endcan    
        </tr>
        @endforeach
    </tbody>
  </table>
    </div>
  </div>
@stop
  @section('css')
      <link rel="stylesheet" href="/css/admin_custom.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
      <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
  
      @stop
  
  @section('js')
  
      <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
      <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
      <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
      <script>
        new DataTable('#expsss',{
          responsive: true,
          autowidth: false,
  
          "language":{
            "lengthMenu":"Mostrar _MENU_ registros por pagina",
            "zeroRecords": "Nada encontrado",
            "info": "Mostrando la pagina _PAGE_ de _PAGES_",
            "infoEmpty": "No records available",
            "search": "Buscar"
          }
        });
  
        </script>
        @endsection
  