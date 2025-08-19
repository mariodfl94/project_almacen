@extends('adminlte::page')

@section('title', 'Combustible')

@section('content_header')
    <h1>Combustible</h1>
@stop


@section('content')


    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('livewire.fuels.index') }}" class="nav-link disabled">Combustible</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.entrancearts.fuelse') }}" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.fuelsd') }}" class="nav-link">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.brands.indexf') }}" class="nav-link">Marcas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.categories.indexf') }}" class="nav-link">Categorias</a>
                </li>
            </ul>
        </div>
    </nav>


    {{-- div class="accordion" id="accordionExample">
    <div class="card">
      <div class="card-header" id="headingOne">
        <h2 class="mb-0">
          <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            Combustible
          </button>
        </h2>
      </div> --}}

    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
        <div class="card-body">
            {{-- @can('livewire.fuels.create') --}}
            <p>
                <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button"
                    aria-expanded="false" aria-controls="collapseExample">
                    Nuevo

                </a>
                <a href="{{ route('livewire.fuels.create') }}" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>

                <a href="{{ route('livewire.fuels.export') }}" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>


                <a href="{{ route('livewire.fuels.pdf') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                        class="far fa-file-pdf"></span> Exportar Pdf</a>

            </p>
      
            <hr />
            <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    @include('livewire.fuels.create')
                </div>
            </div>
          </div>
        </div>


            {{-- @endcan --}}

            {{-- <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span> 
                Nuevo
              </button> --}}

            <div class="card">
                <div class="card-body">

                    <table id="fuels" class="table table-striped" style="width:100%">
                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                {{-- <th>precio</th> --}}
                                <th>Area</th>
                                <th>Unidad</th>
                                <th>Uso</th>
                                <th>Stock</th>
                                {{-- }} <th>Cntidad Maxima</th> --}}
                                <th>Estado</th>
                                <th>Cantidad Máxima</th>
                                <th>Gráfica</th>
                                <th>Descripción</th>

                                @can('livewire.fuels.edit')
                                    <th>Modificar</th>
                                @endcan
                                @can('livewire.fuels.destroy')
                                    <th>Eliminar</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fuels as $fuel)
                                <tr>
                                    <th>{{ $fuel->id }}</th>
                                    <td>{{ $fuel->name }}</td>
                                    {{-- }} <td>{{ $fuel->price}}</td> --}}
                                    <td>{{ $fuel->area }}</td>
                                    <td>{{ $fuel->unidad }}</td>
                                    <td>{{ $fuel->use }}</td>
                                    <td>{{ $fuel->stock }}</td>
                                    <td>{{ $fuel->status }}</td>
                                    <td>{{ $fuel->cant_max }}</td>
                                    <td>
                                        <div class="progress">
                                            <?php
                                            
                                            $valorMin = 0;
                                            $valorMax = $fuel->cant_max;
                                            $valorObtenido = $fuel->stock;
                                            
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
                                    </td>
                                    <td>{{ $fuel->description }} </td>
                                    @can('livewire.fuels.edit')
                                        <td>
                                            <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                            aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                            Modificar
                                        </button> 
                                        <div class="collapse" id="Example">
                                            <div class="card card-body">
                                                @include('livewire.fuels.edit')
                                            </div>
                                        </div>
                                            {{--<a href="{{ route('livewire.fuels.edit', $fuel) }}"
                                                class='btn btn-primary btn-xs'>modificar</a>
                                        --}}</td>
                                    @endcan
                                    @can('livewire.fuels.destroy')
                                        <td>
                                            <form action="{{ route('livewire.fuels.destroy', $fuel) }}"method="POST">
                                                @method('delete')
                                                @csrf
                                                <input type="submit" value="Eliminar" class="btn btn-danger btn-xs"
                                                    onclick="return confirm('¿Seguro que deseas eliminar el dato?')">
                                        </td>
                                    @endcan
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
              </div></div>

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
        new DataTable('#fuels', {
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



