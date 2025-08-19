@extends('adminlte::page')

@section('title', 'Envios')

@section('content_header')
    <h1>Envios</h1>
@stop



@section('content')

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('livewire.shoppings.index') }}" class="nav-link">Compras</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.providers.index') }}" class="nav-link">Proveedores</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.returnes.index') }}" class="nav-link disabled">Envios</a>
                </li>
                {{-- }} <li class="nav-item">
                <a href="{{route('livewire.returnes.ppm')}}" class="nav-link">Promedio Ponderado</a>
            </li> --}}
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
        <a href="{{ route('livewire.returnes.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Importar Excel</a>
        <a href="{{ route('livewire.returnes.export') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Exportar Excel</a>
        <a href="{{ route('livewire.returnes.pdf') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Exportar Pdf</a>
        <a href="{{ route('livewire.returnes.pdf') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Método Promedio Ponderado</a>
        <a href="{{ route('livewire.returnes.pdf') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Método Promedio Ponderado</a>


        <hr />
    <div class="collapse" id="collapseExample">
        <div class="card card-body">
            @include('livewire.returns.create')
        </div>
    </div>







    <div class="card">
        <div class="card-body">
            <table id="returnes" class="table table-striped" style="width:100%">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th></th>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Cantidad</th>
                        <th>Costo Unitario</th>
                        <th>Costo Total</th>
                        <th>Proveedor</th>
                        <th>Descripción</th>
                        @can('livewire.returnes.edit')
                            <th>Modificar</th>
                        @endcan
                        @can('livewire.returnes.destroy')
                            <th>Eliminar</th>
                        @endcan
                    </tr>
                </thead>
                <tbody>
                    @foreach ($returnses as $returne)
                        <tr>
                            <th>{{ $returne->id }}</th>
                            <th>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="flexCheckChecked">
                                    {{-- <label class="form-check-label" for="flexCheckChecked">
                                  Checked checkbox
                                </label> --}}
                            </th>
                            <td>{{ $returne->article }}</td>
                            {{-- }} <td>{{ $returne->price}}</td> --}}
                            <td>{{ $returne->date }}</td>
                            <td>{{ $returne->amount }}</td>
                            <td>{{ $returne->cost_un }}</td>
                            <td>{{ $returne->cost_to }}</td>
                            <td>{{ $returne->provider->name }}</td>
                            <td>{{ $returne->description }} </td>
                            @can('livewire.returnes.edit')
                                <td>
                                    <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                    aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                    Modificar
                                </button> 
                                <div class="collapse" id="Example">
                                    <div class="card card-body">
                                        @include('livewire.returnes.edit')
                                    </div>
                                </div>
                                    {{--<a href="{{ route('livewire.returnes.edit', $returne) }}"
                                        class='btn btn-primary btn-xs'>modificar</a>--}}
                                </td>
                            @endcan
                            @can('livewire.returnes.destroy')
                                <td>
                                    <form action="{{ route('livewire.returnes.destroy', $returne) }}"method="POST">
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

    <div class="card">
        <div class="card-body">
    <form action="route{{'livewire.returnes.store'}}" method="POST">
        <table>
            {{ csrf_field() }}
            <thead>
            <tr role="row">
                <th>Name</th>
                <th>Date</th>
                <th>Attended</th>
            </thead>
            <tbody>
    
            <?php date_default_timezone_set('Asia/Baghdad') ?>
            @foreach ($returnses as $returne)
            <tr>
                <input type="hidden" name="returne_id[]" id="" value="{{$returne->id}}">
                <input type="hidden" name="date" value="{{date('Y-m-d')}}">
                <td colspan=""> {{$returne->name}} </td>
                <td colspan=""> {{date('Y-m-d')}} </td>
                <td colspan="1">
                    <input style="border:none" type="checkbox" name="attended[]" id="">
                </td>
            </tr>
            @endforeach
    
            </tbody>
    
        </table>
    
        <button type="submit" class="btn btn-block btn-primary btn-lg">
            Insert
        </button>
    </form>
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
        new DataTable('#returnes', {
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
    {{--<script>
     table = $('#returnes').DataTable({ columnDefs: [ { orderable: false, targets: [1, 2, 3] } ] }); $('#submit').on('click', function (e) { e.preventDefault(); var data = table.$('input, select').serialize(); alert( 'The following data would have been submitted to the server: \n\n' + data.substr(0, 120) + '...' ); });
    </script>
        --}}@endsection
