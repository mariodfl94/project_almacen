@extends('adminlte::page')

@section('title', 'Herramienta')

@section('content_header')
    <h1>Herramientas</h1>
@stop

@section('content')


    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('livewire.tools.index') }}" class="nav-link disabled">Herramientas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.entrancearts.index') }}" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.toold') }}" class="nav-link">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.devs.index') }}" class="nav-link">Devoluciones</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.demanda') }}" class="nav-link">Demanda</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.restrictdeliveries.index') }}" class="nav-link">Restricciones</a>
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
        <a href="{{ route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Importar Excel</a>
        <a href="{{ route('livewire.tools.export') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Exportar Excel</a>
        <a href="{{ route('livewire.tools.pdf') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Exportar Pdf</a>

        <hr />
    <div class="collapse" id="collapseExample">
        <div class="card card-body">
            @include('livewire.tools.create')
        </div>
    </div>



    <div class="card">
        <div class="card-body">



            <table id="tools" class="table table-striped" style="width:100%">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th>nombre</th>
                        {{-- <th>precio</th> --}}
                        <th>Código</th>
                        <th>Medida</th>
                        <th>Material</th>
                        <th>area</th>
                        <th>stock</th>
                        {{-- }} <th>Cntidad Maxima</th> --}}
                        <th>Estado</th>
                        {{-- }} <th>Cantidad Maxima</th> --}}

                        <th>descripcion</th>
                        {{-- }} <th>ver mas</th> --}}
                        {{-- @can('livewire.tools.edit') --}}
                        <th>modificar</th>
                        {{-- @endcan
                        @can('livewire.tools.destroy') --}}
                        <th>eliminar</th>
                        {{-- @endcan --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tools as $tool)
                        <tr>
                            <th>{{ $tool->id }}</th>
                            <td>{{ $tool->name }}</td>
                            {{-- }} <td>{{ $tool->price}}</td> --}}
                            <td>{{ $tool->codigo }}</td>
                            <td>{{ $tool->medida }}</td>
                            <td>{{ $tool->material }}</td>
                            <td>{{ $tool->id_area }}</td>
                            <td>{{ $tool->stock }}</td>
                            <td>{{ $tool->status }}</td>
                            {{-- }} <td>{{ $tool->cant_max }}</td> --}}

                            <td>{{ $tool->description }} </td>
                            {{-- }} <td><a href="{{ route('livewire.tools.show', $tool->id) }}" class='btn btn-success btn-xs'>Ver
                                    mas</a> --}}

                            {{-- @can('livewire.tools.edit') --}}
                            <td>
                                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                Modificar
                            </button> 
                            <div class="collapse" id="Example">
                                <div class="card card-body">
                                    @include('livewire.tools.edit')
                                </div>
                            </div>

                                {{-- }}                                <a href="{{ route('livewire.tools.edit', $tool) }}"
                                        class='btn btn-primary btn-xs'>modificar</a>
--}}
                               {{--}} <a href="{{ route('livewire.tools.edit', $tool->id) }}" data-placement="top"
                                    data-target="#modal-edit-customers{{ $tool->id }}" data-toggle="modal"
                                    id="modal-edit" title="Edit"class='btn btn-primary'>Editar</a>
                                {{-- <a href="{{ route('livewire.tools.edit', $tool) }}"
                                        class='btn btn-primary btn-xs'>modificar</a> --}}

                             {{--}}   <div class="modal fade" id="modal-edit-customers{{ $tool->id }}" role="dialog"
                                    aria-hidden="true" aria-hidden="false">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-dialog modal-sm modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                  
                                                    @include('livewire.tools.edit')

                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}

                            </td>
                            {{-- @endcan
                            @can('livewire.tools.destroy') --}}
                            <td>
                                <form action="{{ route('livewire.tools.destroy', $tool) }}"method="POST">
                                    @method('delete')
                                    @csrf
                                    <input type="submit" value="Eliminar"
                                        class="btn btn-danger btn-xs"onclick="return confirm('¿Seguro que deseas eliminar el dato?')">
                            </td>
                            {{-- @endcan --}}
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>



    {{-- <td>
                                <div class="progress">
                                    <?php
                                    
                                    $valorMin = 0;
                                    $valorMax = $tool->cant_max;
                                    $valorObtenido = $tool->stock;
                                    
                                    $mid = $valorMax * 0.5;
                                    $top = $valorMax * 0.85;
                                    // $porc=$valorObtenido;
                                    ?>
                                    <div class="progress-bar progress-bar-striped bg-success progress-bar-nuby progress-bar-striped active"
                                        role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>"
                                        aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>"
                                        style="width: <?php echo ($valorObtenido * 100) / $valorMax; ?>%">

                                    </div>

                                </div>
                            </td> --}}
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
        new DataTable('#tools', {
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
      $valorMax = $tool->cant_max;
      $valorObtenido = $tool->stock;
      $mid=$valorMax*0.5;
      $top=$valorMax*0.85;
      if($tool->stock >0){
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
