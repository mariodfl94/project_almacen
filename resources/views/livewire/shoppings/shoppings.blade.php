@extends('adminlte::page')

@section('title', 'Compras')

@section('content_header')
    <h1>Compras</h1>
@stop



@section('content')

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('livewire.shoppings.index') }}" class="nav-link disabled">Compras</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.providers.index') }}" class="nav-link">Proveedores</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.returnes.index') }}" class="nav-link">Envios</a>
                </li>
                {{-- }} <li class="nav-item">
                <a href="{{route('livewire.shoppings.ppm')}}" class="nav-link">Promedio Ponderado</a>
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
        <button class="btn btn-success" type="button" data-toggle="collapse" data-target="#collapseexcel"
            aria-expanded="false" aria-controls="collapseexcel"><span class="fab fa-file-excel"></span>
            Importar Excel
        </button>
         <a href="{{ route('livewire.shoppings.export') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Exportar Excel</a>
        <a href="{{ route('livewire.shoppings.pdf') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Exportar Pdf</a>
        <a href="{{ route('livewire.shoppings.pdf') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                class="far fa-file-excel"></span> Método Promedio Ponderado</a>
        <a href="{{ route('livewire.shoppings.pdf') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                class="far fa-file-pdf"></span> Método Promedio Ponderado</a>


        <hr />
    <div class="collapse" id="collapseExample">
        <div class="card card-body">
            @include('livewire.shoppings.create')
        </div>
    </div>


    <div class="collapse" id="collapseexcel">
        <div class="card card-body">
            @include('livewire.shoppings.file_excel')
        </div>
    </div>





    <div class="card">
        <div class="card-body">
            <form action="{{ route('livewire.shoppings.view_shoppings') }}" method="get">
                {{ csrf_field() }}

                <table id="shoppings" class="table table-striped" style="width:100%">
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
                            @can('livewire.shoppings.edit')
                                <th>Modificar</th>
                            @endcan
                            @can('livewire.shoppings.destroy')
                                <th>Eliminar</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($shoppings as $shopping)
                            <tr>
                                <th>
                                    {{ $shopping->id }}
                                </th>
                                <th>
                                    <div class="form-check">
                                        <input type="checkbox" name="id[]" id="id[]"
                                            class="form-check-input valores2" value="{{ $shopping->id }}">
                                    </div>
                                </th>
                                <td>{{ $shopping->article }}</td>
                                {{-- }} <td>{{ $shopping->price}}</td> --}}
                                <td>{{ $shopping->date }}</td>
                                <td>{{ $shopping->amount }}</td>
                                <td>{{ $shopping->cost_un }}</td>
                                <td>{{ $shopping->cost_to }}</td>
                                <td>{{ $shopping->provider->name }}</td>
                                <td>{{ $shopping->description }} </td>
                                @can('livewire.shoppings.edit')
                                    <td>
                                        <button class="btn btn-primary" type="button" data-toggle="collapse"
                                            data-target="#Example" aria-expanded="false" aria-controls="collapseExample"><span
                                                class="fab fa-dochub"></span>
                                            Modificar
                                        </button>
                                        <div class="collapse" id="Example">
                                            <div class="card card-body">
                                                @include('livewire.shoppings.edit')
                                            </div>
                                        </div>
                                    </td>
                                @endcan
                                @can('livewire.shoppings.destroy')
                                    <td>
                                        <form action="{{ route('livewire.shoppings.destroy', $shopping) }}"method="POST">
                                            @method('delete')
                                            @csrf
                                            <input type="submit" value="Eliminar" class="btn btn-danger btn-xs"
                                                onclick="return confirm('¿Seguro que deseas eliminar el dato?')">
                                        </form>
                                    </td>
                                @endcan
                            </tr>
                        @endforeach
                    </tbody>
                </table>


                <button type="submit" class="btn btn-primary" >
                    Enviar
                </button>
        


            </form>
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
        new DataTable('#shoppings', {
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
    <script>
        /*function ValidarCheck() {
         //   var validar = document.getElementById("id[]").value;
           // var ids = document.querySelectorAll("input[name='id[]']:checked");
           var ids = document.querySelectorAll("input[name='id[]']:checked");
	 console.log(ids)
           

        }*/
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    Swal.fire({
  title: "The Internet?",
  text: "That thing is still around?",
  icon: "warning"
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Yes dalete it'
});
    </script>
@endsection
