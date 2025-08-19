
@extends('adminlte::page')

@section('title', 'PRINCIPAL')

@section('content_header')
    <h1>Herramientas : aumentar cuantos estan en desuso o dados de baja</h1>
@stop



@section('content')


<ul class="nav justify-content-center">
{{--}}
  <li class="nav-item">
    <a class="nav-link" href="#">MARCA</a>
  </li>
  <li class="nav-item">
    <a class="nav-link " href="#">Categoria</a>
  </li>
  <li class="nav-item">
    <a class="nav-link " href="#">Estados</a>
  </li>
</ul>--}}




@if(session('mensaje'))
<div class='alert alert-danger'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif



<div class="card">
  <div class="card-body">

    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">ID</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->id }}</label>
      </div>
    </div>
 
    
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Nombre</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->name }}</label>
      </div>
    </div>
 
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Precio</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->price }}</label>
      </div>
    </div>


    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Stock</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->stock }}</label>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Cantidad Maxima</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->cant_max }}</label>
      </div>
    </div>


  
  <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Medida</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->medida }}</label>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Codigo</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->codigo }}</label>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Material</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->material }}</label>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Area</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->area}}</label>
      </div>
    </div>


    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Marca</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->brand}}</label>
      </div>
    </div>


    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Categoria</label>
      </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">{{$tool->categories}}</label>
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
      new DataTable('#tool',{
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
