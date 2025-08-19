@extends('adminlte::page')

@section('title', 'Explosivos')

@section('content_header')
    <h1>Entrega de Explosivos</h1>
@stop


@section('content')

    @if (session('mensaje'))
        <div class='alert alert-danger'>
            <strong>{{ session('mensaje') }}</strong>
        </div>
    @endif


    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('livewire.explosives.index') }}" class="nav-link">Combustible</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.entrancearts.explosivese') }}" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.explosivesd') }}" class="nav-link disabled">Salidas</a>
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
                <a href="{{ route('livewire.tools.create') }}" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Importar Excel</a>

                <a href="{{ route('livewire.deliveryarts.exportexplosives') }}" class="btn btn-success" role="button"
                    aria-disabled="true"><span class="far fa-file-excel"></span> Exportar Excel</a>

                {{-- }}   <a href="{{ route('livewire.deliveryarts.pdfexplosivesd') }}" class="btn btn-danger" role="button"
                    aria-disabled="true"><span class="far fa-file-pdf"></span> Exportar Pdf</a>
--}}
                <button type="button" class="btn btn-danger" data-toggle="modal"
                    data-target="#modal-edit-customers{{-- {{ $tool->id }} --}}">
                    <span class="far fa-file-pdf"></span>
                    Exportar Pdf
                </button>

                {{-- modal de insercion devolucion --}}



                <!-- Modal imoprtacion excel-->
            <div class="modal fade" id="modal-edit-customers{{-- {{ $tool->id }} --}}" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <!--formulario-->
                        <h5>Exportar por rango de fechas{{-- {{ $tool->id --}}</h5>
                        <hr>
                        {!! Form::open([
                            'route' => 'livewire.deliveryarts.pdfexplosivesd',
                            'method' => 'GET',
                            'files' => true,
                            'role' => 'form',
                        ]) !!}
                        <div class="form-row">
                            <div class="form-group col-md-10">
                                {!! Form::label('date_in', 'Fecha Inicial:', ['class' => 'negrita']) !!}
                                {!! Form::date('date_in', null, [
                                    'class' => 'form-control',
                                    'placeholder' => 'fecha',
                                    'required' => 'required',
                                ]) !!}
                                @error('date_in')
                                    <span class='text-danger'>{{ $message }}</span>
                                @enderror
                            </div><br>

                            <div class="form-group col-md-10">
                                {!! Form::label('date_fin', 'Fecha Final:', ['class' => 'negrita']) !!}
                                {!! Form::date('date_fin', null, [
                                    'class' => 'form-control',
                                    'placeholder' => 'fecha',
                                    'required' => 'required',
                                ]) !!}
                                @error('date_fin')
                                    <span class='text-danger'>{{ $message }}</span>
                                @enderror
                            </div>


                            {!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
                            {!! Form::close() !!}
                            </form>
                            <!--fin formuklarios-->
                        </div>
                    </div>
                </div>
            </div>

            </p>

            <hr />
            <div class="collapse" id="collapseExample">
                <div class="card card-body">
                    @include('livewire.deliveryarts.createe')
                </div>
            </div>

            <div class="card">
                <div class="card-body">

                    <table id="fuels" class="table table-striped" style="width:100%">
                        <thead>



                            <tr>
                                <th>ID</th>
                                <th>fecha entrada</th>
                                <th>hora</th>
                                <th>trabajador</th>
                                <th>articulo</th>
                                <th>cantidad</th>
                                <th>fecha devolucion</th>
                                <th>description</th>
                                @can('livewire.deliveryarts.edit')
                                    <th>modificar</th>
                                    <th>Eliminar</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deliveryarts as $deliveryart)
                                <tr>
                                    <th>{{ $deliveryart->id }}</th>
                                    <td>{{ $deliveryart->date_ent }}</td>
                                    <td>{{ $deliveryart->time }}</td>
                                    <td>{{ $deliveryart->name }}</td>
                                    <td>{{ $deliveryart->names }}</td>
                                    <td>{{ $deliveryart->amount }} </td>
                                    <td>{{ $deliveryart->date_dev }} </td>
                                    <td>{{ $deliveryart->description }} </td>
                                    @can('livewire.deliveryarts.edit')
                                        <td>
                                            <button class="btn btn-primary" type="button" data-toggle="collapse"
                                                data-target="#Example" aria-expanded="false"
                                                aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                                Modificar
                                            </button>
                                            <div class="collapse" id="Example">
                                                <div class="card card-body">
                                                    @include('livewire.deliveryarts.edit')
                                                </div>
                                            </div>
                                        </td>
                                    @endcan
                                    @can('livewire.deliveryarts.destroy')
                                        <td>
                                            <form
                                                action="{{ route('livewire.deliveryarts.destroy', $deliveryart) }}"method="POST">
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
