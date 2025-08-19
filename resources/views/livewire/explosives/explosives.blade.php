@extends('adminlte::page')

@section('title', 'Explosivos')

@section('content_header')
    <h1>Explosivos</h1>
@stop


@section('content')
    {{-- }}
    @if (session('mensaje'))
        <div class='alert alert-danger'>
            <strong>{{ session('mensaje') }}</strong>
        </div>
    @endif --}}

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('livewire.explosives.index') }}" class="nav-link disabled">Explosivos</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.entrancearts.explosivese') }}" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.explosivesd') }}" class="nav-link">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.brands.indexe') }}" class="nav-link">Marcas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.categories.indexe') }}" class="nav-link">Categorias</a>
                </li>
            </ul>
        </div>
    </nav>


    {{-- }
<div class="accordion" id="accordionExample">
    <div class="card">
      <div class="card-header" id="headingOne">
        <h2 class="mb-0">
          <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            Explosivos
          </button>
        </h2>
      </div>
  
      <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
        <div class="card-body">
       
       
          @can('livewire.explosives.create')
            <p>
                <a class="btn btn-primary" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                 Nuevo 
                </a>
              </p>
              <div class="collapse" id="collapseExample">
                <div class="card card-body">
               
               @include('livewire.explosives.create')  
                 </div>
              </div>
           @endcan

</div>
  </div> --}}


    {{-- <div class="accordion" id="accordionExample">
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

                <a href="{{ route('livewire.explosives.create') }}" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>
                <a href="{{ route('livewire.explosives.export') }}" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>
                <a href="{{ route('livewire.explosives.pdf') }}" class="btn btn-danger" role="button"
                    aria-disabled="true"><span class="far fa-file-pdf"></span> Exportar Pdf</a>

            </p>

            <hr />
            <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    @include('livewire.explosives.create')
                </div>
            </div>

            <div class="card">
                <div class="card-body">

                  <table id="explosives" class="table table-striped" style="width:100%">
                    <thead>
    
                        <tr>
                            <th>ID</th>
                            <th>nombre</th>
                            {{-- <th>precio</th> --}}
                            <th>area</th>
                            <th>stock</th>
                            {{-- }} <th>Cntidad Maxima</th> --}}
                            <th>Cantidad Máxima</th>
                            <th>Gráfica</th>
                            <th>descripcion</th>
                    
                            @can('livewire.explosives.edit')
                                <th>modificar</th>
                            @endcan
                            @can('livewire.explosives.destroy')
                                <th>eliminar</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($explosives as $explosive)
                            <tr>
                                <th>{{ $explosive->id }}</th>
                                <td>{{ $explosive->name }}</td>
                                {{-- }} <td>{{ $explosive->price}}</td> --}}
                                <td>{{ $explosive->id_area }}</td>
                                <td>{{ $explosive->stock }}</td>
                                <td>{{ $explosive->cant_max }}</td>
                                <td>
                                  <div class="progress">
                                      <?php
                                      
                                      $valorMin = 0;
                                      $valorMax = $explosive->cant_max;
                                      $valorObtenido = $explosive->stock;
                                      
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
                                <td>{{ $explosive->description }} </td>
                                
    
                                    @can('livewire.explosives.edit')
                                    <td>
                                      <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                      aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                      Modificar
                                  </button> 
                                  <div class="collapse" id="Example">
                                      <div class="card card-body">
                                          @include('livewire.explosives.edit')
                                      </div>
                                  </div>
                                      {{--<a href="{{ route('livewire.explosives.edit', $explosive) }}"
                                            class='btn btn-primary btn-xs'>modificar</a>--}}
    
                                    </td>
                                @endcan
                                @can('livewire.explosives.destroy')
                                    <td>
                                        <form action="{{ route('livewire.explosives.destroy', $explosive) }}"method="POST">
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





            {{-- }}  @include('livewire.expansee.expanse_e')
       --}}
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
        new DataTable('#explosives', {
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



<!--<div class="accordion" id="accordionExample">
  <div class="card">
    <div class="card-header" id="headingOne">
      <h2 class="mb-0">
        <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
          Collapsible Group Item #1
        </button>
      </h2>
    </div>

    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
      <div class="card-body">
        Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header" id="headingTwo">
      <h2 class="mb-0">
        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
          Collapsible Group Item #2
        </button>
      </h2>
    </div>
    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
      <div class="card-body">
        Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-header" id="headingThree">
      <h2 class="mb-0">
        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
          Collapsible Group Item #3
        </button>
      </h2>
    </div>
    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
      <div class="card-body">
        Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
      </div>
    </div>
  </div>
</div>-->
