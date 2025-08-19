ñlkñk
@extends('adminlte::page')

@section('title', 'PRINCIPAL')

@section('content_header')
    <h1>VENCIMIENTO DE PRODUCTOS</h1>
@stop



@section('content')

@if(session('mensaje'))
<div class='alert alert-danger'>
    <strong>{{ session('mensaje') }}</strong>
</div>
@endif









<table id="expires" class="table table-striped" style="width:100%">
  <thead>
   
      <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Stock</th>
          <th>Vencimiento</th>
          <th>Estado</th>  
      </tr>
    </thead>
  <tbody>
  @foreach($expires as $expire)
      <tr>
          <th>{{ $expire->id }}</th>
          <td>{{ $expire->name }}</td>
          <td>{{ $expire->stock}}</td>
          <td>{{ $expire->vencity}}</td>
          @php
          //fecha actual
             $carbon = new \Carbon\Carbon();
              $now=$carbon::now()->format('Y-m-d');
            //fecha de tabla

              $fechaAntigua  = $expire->vencity;
           //resta
              $cantidadDias = $fechaAntigua->diffInDays($now);
                if($cantidadDias<=5){
                    echo "<th style='background-color:#CB4335 ;color:#fff;'><h5>Dias de expiracion: $cantidadDias  </h5></th>";
                }elseif($cantidadDias>5 && $cantidadDias<=15){
              echo "  <th style='background-color:#D68910;;color:#fff;'> <h5>Dias de expiracion: $cantidadDias  </h5>  </th>";
                }elseif($cantidadDias>15 ){
              echo "  <th style='background-color:#2ECC71;;color:#fff;'> <h5>Dias de expiracion: $cantidadDias  </h5>  </th>";
                }
          @endphp
          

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
      new DataTable('#providers',{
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
