


@extends('adminlte::page')

@section('title', 'Categorias')

@section('content_header')
    <h1>Categorias</h1>
@stop


@section('content')

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav">
    <li class="nav-item">
        <a  href="#profile" class="nav-link" href="#">Herramientas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.entrancearts.index')}}" class="nav-link" >Entradas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.deliveryarts.index')}}" class="nav-link" >Salidas</a>
      </li>
      <li class="nav-item">
        <a  href="#profile" class="nav-link" href="#">Devoluciones</a>
      </li>
      <li class="nav-item">
        <a  href="#profile" class="nav-link" href="#">Demanda</a>
      </li>
      
      <li class="nav-item">
        <a  href="{{ route('livewire.brands.index')}}" class="nav-link" href="#">Marcas</a>
      </li>
      <li class="nav-item">
        <a  href="{{ route('livewire.categories.index')}}" class="nav-link disabled" href="#">Categorias</a>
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
    @include('livewire.categories.create')
  </div>
</div>

<div class="card">
  <div class="card-body">

    <table id="categories" class="table table-striped" style="width:100%">
      <thead>
          <tr>
              <th>ID</th>
              <th>Marca</th>
              <th>Modificar</th>
              <t>Eliminar</t>
          </tr>
        </thead>
      <tbody>
      @foreach($categories as $category)
          <tr>
              <th>{{ $category->id }}</th>
              <td>{{ $category->categories }}</td>
             
              
              <td>
                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                Modificar
            </button> 
            <div class="collapse" id="Example">
                <div class="card card-body">
                    @include('livewire.categories.edit')
                </div>
            </div>
             {{--}} <a href="{{ route('livewire.brands.edit', $category)}}" class='btn btn-primary btn-xs'>modificar</a>
             --}} </td>
              <td><form action="{{ route('livewire.brands.destroy',$category)}}"method="POST">
              @method('delete')
              @csrf
              <input type="submit" value="Eliminar" class="btn btn-danger btn-xs" onclick="return confirm('¿Seguro que deseas eliminar el dato?')" > 
  
     </td>
            
          </tr>
          @endforeach
      </tbody>
    </table>
  </div>
</div>





  </div>
</div>


@stop

@section('css')


<!--
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" integrity="sha384-HSMxcRTRxnN+Bdg0JdbxYKrThecOKuH5zCYotlSAcp1+c8xmyTe9GYg1l9a69psu" crossorigin="anonymous">
-->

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

<script src="{{ asset('js/app.js') }}" defer></script>
<script src="/resources/js/app.js"></script>
<script src="/resources/js/bootstrap.js"></script>
  <script>
    var table = new DataTable('#categories', {
    language: {
        url: '//cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json',
    },
});
      </script>
      @endsection


  
  
  <!--final ---Status-->
  






  