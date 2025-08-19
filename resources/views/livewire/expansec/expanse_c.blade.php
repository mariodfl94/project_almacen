@extends('adminlte::page')

@section('title', 'Combustible')

@section('content_header')
    <h1>Entrega de Combustible</h1>
@stop


@section('content')

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
    <li class="nav-item">
        <a  href="{{ route('livewire.fuels.index')}}"  class="nav-link " href="#">Combustible</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.expansec.index')}}" class="nav-link" >Entradas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.expansec.index')}}" class="nav-link disabled" >Salidas</a>
      </li>
          
    </ul>
  </div>
</nav>


<div class="card">
  <div class="card-body">
    <p>
      <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
      Nuevo 

      </a>
      <a href="{{route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>
      <a href="{{route('livewire.tools.create') }}" class="btn btn-danger" role="button" aria-disabled="true"><span class="far fa-file-pdf"></span> Exportar Pdf</a>
      
      <a href="{{route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>	
    </p> 

 <hr/>
 <div class="collapse" id="collapseExample">
   <div class="card card-body">
     @include('livewire.expansec.create')
   </div>
 </div>

   {{-- @can('livewire.expansec.create')
    <a href="{{ route('livewire.expansec.create') }}" class="btn btn-primary"> Agregar</a>
    @endcan--}}
<br>
<table id="expanse_cs" class="table table-striped" style="width:100%">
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
          @can('livewire.expansec.edit')
          <th>Modificar</th>
          @endcan
          @can('livewire.expansec.destroy')
          <th>Eliminar</th>
          @endcan
      </tr>
    </thead>
  <tbody>
  @foreach($expanse_cs as $expanse_c)
      <tr>
          <th>{{ $expanse_c->id }}</th>
          <td>{{ $expanse_c->date }}</td>
          <td>{{ $expanse_c->use}}</td>
          <td>{{ $expanse_c->destiny}}</td>
          <td>{{ $expanse_c->amount}}</td>
          <td>{{ $expanse_c->id_fuel}}</td>
          <td>{{ $expanse_c->id_user}}</td>
          <td>{{ $expanse_c->description }} </td>
          @can('livewire.expansec.edit')
          <td><a href="" class='btn btn-primary btn-xs'>modificar</a>
         
          </td>
          @endcan
          @can('livewire.expansec.destroy')
          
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
      new DataTable('#expanse_cs',{
        responsive: true,
            autowidth: false,

            "language": {
                "decimal": ",",
                "thousands": ".",
                "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "infoPostFix": "",
                "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                "loadingRecords": "Cargando...",
                "lengthMenu": "Mostrar _MENU_ registros",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                },
                "processing": "Procesando...",
                "search": "Buscar:",
                "searchPlaceholder": "Buscar",
                "zeroRecords": "No se encontraron resultados",
                "emptyTable": "Ningún dato disponible en esta tabla",
                "aria": {
                    "sortAscending": ": Activar para ordenar la columna de manera ascendente",
                    "sortDescending": ": Activar para ordenar la columna de manera descendente"
                },
            }
        });
      </script>
      @endsection
