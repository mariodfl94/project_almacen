
@extends('adminlte::page')

@section('title', 'ENTREGAS')

@section('content_header')
    <h1>Entregas</h1>
@stop

@section('content')


<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
    <li class="nav-item">
        <a  href="{{ route('livewire.products.index')}}"  class="nav-link " href="#">Productos</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.entries.index')}}" class="nav-link" >Entradas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.deliverypuls.index')}}" class="nav-link disabled" >Salidas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.brandsps.index')}}" class="nav-link" href="#">Marcas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.categoriesps.index')}}" class="nav-link " href="#">Categorias</a>
      </li>
      <li class="nav-item">
        <a  href="#profile" class="nav-link" href="#">Vencimientos</a>
      </li>
      
    </ul>
  </div>
</nav>


@if(session('mensaje'))
<div class='alert alert-danger'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif











@can('livewire.deliverypuls.create')
<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <a href="{{ route('livewire.deliverypuls.create') }}" class="btn-btn-primary"> nuevo</a>
    </div>
  </div>
</div>
@endcan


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
          @include('livewire.categories.create')
        </div>
      </div>




<table id="deliverypuls" class="table table-striped" style="width:100%">
  <thead>
   
     
      <tr>
          <th>ID</th>
          <th>fecha entrada</th>
          <th>hora</th>
          <th>trabajador</th>
          <th>articulo</th>
          <th>cantidad</th>
  
          <th>description</th>
          <th></th>
      </tr>
    </thead>
  <tbody>
  @foreach($deliverypuls as $deliverypul)
      <tr>
          <th>{{ $deliverypul->id }}</th>
          <td>{{ $deliverypul->date_ent }}</td>
          <td>{{ $deliverypul->time}}</td>
          <td>{{ $deliverypul->user->name }}</td>
          <td>{{ $deliverypul->article->name }}</td>
          <td>{{ $deliverypul->amount }} </td>

          <td>{{ $deliverypul->description }} </td>
          @can('livewire.deliverypuls.edit')
          <td><a href="{{ route('livewire.deliverypuls.edit', $deliverypul)}}" class='btn btn-primary btn-xs'>modificar</a>
        
          </td> @endcan
          @can('livewire.deliverypuls.destroy')
          <td> <form action="{{ route('livewire.deliverypuls.destroy',$deliverypul)}}"method="POST">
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
      new DataTable('#deliverypuls',{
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
