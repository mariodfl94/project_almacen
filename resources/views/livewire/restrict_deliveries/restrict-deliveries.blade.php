@extends('adminlte::page')

@section('title', 'Restricciones')

@section('content_header')
    <h1>Restricciones de Herramientas</h1>
@stop

@section('content')


    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('livewire.tools.index') }}" class="nav-link">Herramientas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.entrancearts.index') }}" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.toold') }}" class="nav-link">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.restrictdeliveries.index') }}" class="nav-link disabled">Restricciones</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.demanda') }}" class="nav-link">Demanda</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.brands.indext') }}" class="nav-link">Marcas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.categories.indext') }}" class="nav-link">Categorias</a>
                </li>
            </ul>
        </div>
    </nav>

    @if (session('mensaje'))
        <div class='alert alert-danger'>
            <strong>{{ session('mensaje') }}</strong>
        </div>
    @endif



    <P>
        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
            aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
            Nuevo
        </button>

        <hr />
    <div class="collapse" id="collapseExample">
        <div class="card card-body">
            @include('livewire.restrict_deliveries.create')
        </div>
    </div>



    <div class="card">
        <div class="card-body">



            <table id="restrict_deliverys" class="table table-striped" style="width:100%">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Cargo</th>
                        {{-- <th>precio</th> --}}
                        <th>Artículo</th>
                       {{--}} <th>Cantidad mínima</th>--}}
                        <th>Cantidad máxima</th>
                        {{-- }} <th>ver mas</th> --}}
                        {{-- @can('livewire.restrict_deliverys.edit') --}}
                        <th>Modificar</th>
                        {{-- @endcan
                        @can('livewire.restrict_deliverys.destroy') --}}
                        <th>Eliminar</th>
                        {{-- @endcan --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($restrict_deliverys as $restrict_delivery)
                        <tr>
                            <th>{{ $restrict_delivery->id }}</th>
                            <td>{{ $restrict_delivery->cargo }}</td>
                            {{-- }} <td>{{ $restrict_delivery->price}}</td> --}}
                            <td>{{ $restrict_delivery->article }}</td>
                          {{--}}  <td>{{ $restrict_delivery->cant_min }}</td>--}}
                            <td>{{ $restrict_delivery->cant_max }}</td>

                            {{-- @can('livewire.restrict_deliverys.edit') --}}
                            <td>{{-- <a href="{{ route('livewire.restrict_deliverys.edit', $restrict_delivery) }}"
                                    class='btn btn-primary btn-xs'>Modificar</a> --}}
                                    <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                    aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                    Modificar
                                </button> 
                                <div class="collapse" id="Example">
                                    <div class="card card-body">
                                        @include('livewire.restrict_deliverys.edit')
                                    </div>
                                </div>

                              {{--}}  <button type="button" class="btn btn-primary" data-toggle="modal"
                                    data-target="#modal-edit-customers{{ $restrict_delivery->id }}">
                                    Modificar
                                </button>--}}

                                {{-- Modificar con collapse
                            }}  <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample{{ $restrict_delivery->id }}"
                                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                editar
                            </button>
                                <div class="collapse" id="collapseExample{{ $restrict_delivery->id }}">
                                    <div class="card card-body">
                                        @include('livewire.restrict_deliverys.edit')
                                    </div>
                                </div> --}}



                                <!-- Modal imoprtacion excel-->
                              {{--}}  <div class="modal fade" id="modal-edit-customers{{ $restrict_delivery->id }}"
                                    tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <!--formulario-->
                                            <h5>Modificar restrict_deliveryolución {{-- $restrict_delivery->id --}}</h5>
                                      {{--}}      <hr>
                                            @include('livewire.restrict_deliveries.edit')
                                            <!--fin formuklarios-->
                                        </div>
                                    </div>
                                </div>--}}
                                {{-- fin --}}




                            </td>
                            {{-- }} @endcan
                            @can('livewire.restrict_deliverys.destroy') --}}
                            <td>
                                <form
                                    action="{{ route('livewire.restrictdeliveries.destroy', $restrict_delivery) }}"method="POST">
                                    @method('delete')
                                    @csrf
                                    <input type="submit" value="Eliminar" class="btn btn-danger btn-xs"
                                        onclick="return confirm('¿Seguro que deseas eliminar el dato?')">
                            </td>
                            {{-- }}  @endcan --}}
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@stop

@section('css')

    <link rel="stylesheet" href="owlcarousel/owl.carousel.min.css">
    <link rel="stylesheet" href="owlcarousel/owl.theme.default.min.css">
    <link rel="stylesheet" href="{{ URL::asset('css/owl.css') }}" />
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
        new DataTable('#restrict_deliverys', {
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
{{--
    <td><div class="progress">
      <?php 
      $valorMin = 0;
      $valorMax = $restrict_delivery->cant_max;
      $valorObtenido = $restrict_delivery->stock;
      $mid=$valorMax*0.5;
      $top=$valorMax*0.85;
      if($restrict_delivery->stock >0){
        $porc=($valorObtenido * 100)/$valorMax;
       $porc=round($porc);
      }
      else{
        $porc=$valorObtenido;
    }
      if($valorObtenido <= $mid){
      ?>
      <div class="progress-bar progress-bar-striped bg-success progress-bar-nuby progress-bar-striped active" role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>" aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>" style="width: <?php echo ($valorObtenido * 100) / $valorMax; ?>%">
        <?php echo $porc . '%'; ?>
      </div>
      <?php
      }
      elseif ($valorObtenido > $mid && $valorObtenido <= $top) {
      ?>

      <div class="progress-bar bg-warning progress-bar-nuby progress-bar-striped active" role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>" aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>" style="width: <?php echo ($valorObtenido * 100) / $valorMax; ?>%">
      <?php echo '<font color="white">' . $porc . '%' . '</font>'; ?>
      </div>
      <?php
      }
      elseif ($valorObtenido > $top && $valorObtenido <= $valorMax) {
      ?>
        <div class=" progress-bar bg-danger progress-bar-nuby progress-bar-striped active" role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>" aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>" style="width: <?php echo ($valorObtenido * 100) / $valorMax; ?>%">
          <?php echo $porc . '%'; ?>
          </div>
          <?php
          }
          
         else{
          ?>
        <h5> DATO ERRONEO</h5>
        <?php
         }
        ?>
  </div>
</td> --}}
