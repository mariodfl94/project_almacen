
@extends('adminlte::page')

@section('title', 'PRINCIPAL')

@section('content_header')
    <h1>Reportes</h1>
@stop



@section('content')


@section('content')

<table  class="table table-striped" style="width:100%">
    <thead>
    <!--    <a href="https://www.ionos.es/digitalguide/URL">Texto ancla</a>-->
       
        <tr>
            <th colspan="3">Herramientas</th><tr>
            <td><a href="{{ route('livewire.tools.pdf')}}">Herramientas</a></td>
           <!-- <td><a href="{{ route('livewire.tools.pdf')}}">entradas</a></td>-->
            <td><a href="{{ route('livewire.deliveryarts.pdf')}}">salidas</a></td></tr>
          
        
            <th colspan="3">pulperia</th><tr>  
            <td><a href="{{ route('livewire.products.pdf')}}">productos</a></td> 
            <td><a href="{{ route('livewire.products.expirepdf')}}">vencimientos</a></td> 
            <!--<td>entradas</td> -->
            <td><a href="{{ route('livewire.deliverypuls.pdf')}}">salidas</a></td></tr>
           

            <th colspan="3">campomina</th><tr>
            <td><a href="{{ route('livewire.entries.pdf')}}">llenado</a></td> 
            <td><a href="{{ route('livewire.exits.pdf')}}">salidas</a></td>
             <td><a href="{{ route('livewire.dumpdrunks.pdf')}}">volquetas</a></td> 
             <td><a href="{{ route('livewire.drivers.pdf')}}">choferes</td></tr>  
     
           

    
           
             <th colspan="3">            falta desd aqui Compras</th><tr>
               <td><a href="">compras</a></td> 
                <td><a href="">proveedores</a></td></tr>  
               

   
                <th colspan="3">Usuarios</th><tr>
                    <td><a href="">lista</a></td></tr>  
             
        </tr>
      </thead>
   
  </table>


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
