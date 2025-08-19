@extends('adminlte::page')

@section('title', 'CANCHAMINA')

@section('content_header')
    <h1>Salida de Mineral</h1>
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
                    <a href="{{ route('livewire.entries.index') }}" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.exits.index') }}" class="nav-link disabled">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.dumpdrunks.index') }}" class="nav-link ">Volquetas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.drivers.index') }}" class="nav-link">Choferes</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.minerals.index') }}" class="nav-link">Mineral</a>
                </li>

            </ul>
        </div>
    </nav>







    {{-- @can('livewire.exits.create')
<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <a href="{{ route('livewire.exits.create') }}" class="btn-btn-primary"> nuevo</a>
    </div>
  </div>
</div>
@endcan --}}
    <p>
        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
            aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
            Nuevo
        </button>


        <a href="{{ route('livewire.exits.import') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Importar Excel</a>
        <a href="{{ route('livewire.exits.export') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Exportar Excel</a>
        {{--<a href="{{ route('livewire.tools.create') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Exportar Pdf</a>--}}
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
                        'route' => 'livewire.exits.pdf',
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
            @include('livewire.exits.create')
        </div>
    </div>



    <div class="card">
        <div class="card-body">

            <table id="exits" class="table table-striped" style="width:100%">
                <thead>


                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Cantidad</th>
                        <th>Destino</th>
                        <th>Almacen</th>
                        <th>Volqueta</th>
                        <th>Descripción</th>
                        @can('livewire.exits.edit')
                            <th>Modificar</th>
                            <th>Eliminar</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach ($exits as $exit)
                        <tr>
                            <th>{{ $exit->id }}</th>
                            <td>{{ $exit->date }}</td>
                            <td>{{ $exit->amount }}</td>
                            <td>{{ $exit->destiny }}</td>
                            <td>{{ $exit->area->area }}</td>
                            <td>{{ $exit->dumpdrunks->plate }}</td>
                            <td>{{ $exit->description }}</td>

                            @can('livewire.exits.edit')
                                <td>
                                    <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                    aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                    Modificar
                                </button> 
                                <div class="collapse" id="Example">
                                    <div class="card card-body">
                                        @include('livewire.exits.edit')
                                    </div>
                                </div>
                                    {{--<a href="{{ route('livewire.exits.edit', $exit) }}"
                                        class='btn btn-primary btn-xs'>modificar</a>--}}
                                </td>
                            @endcan
                            @can('livewire.exits.destroy')
                                <td>
                                    <form action="{{ route('livewire.exits.destroy', $exit) }}"method="POST">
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
        new DataTable('#exits', {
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
