@extends('adminlte::page')

@section('title', 'Usuarios')

@section('content_header')
    <h1>Usuarios</h1>
@stop



@section('content')

    @if (session('mensaje'))
        <div class='alert alert-danger'>
            <strong>{{ session('mensaje') }}</strong>
        </div>
    @endif





    {{-- }}
@can('livewire.users.create')

<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <a href="{{route('livewire.users.create') }}"  class="btn-btn-primary"> nuevo</a>
      
    </div>
  </div>
</div>

@endcan --}}


    <a href="{{ route('livewire.users.create') }}" class="btn btn-primary" role="button" aria-disabled="true"><span
            class="fab fa-dochub"></span> Nuevo</a>
    {{-- <a href="{{ route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true" data-target="#exampleModal"><span
  class="far fa-file-excel"></span> Importar Excel</a> --}}
    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#exampleModal">
        <span class="far fa-file-excel"></span> Importar Excel
    </button>
    <a href="{{ route('livewire.users.export') }}" class="btn btn-success" role="button" aria-disabled="true"><span
            class="far fa-file-excel"></span> Exportar Excel</a>
    <a href="{{ route('livewire.users.pdf') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
            class="far fa-file-pdf"></span> Exportar Pdf</a>

    <hr />






    <!-- Modal import excel-->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <!--formulario-->
                <h5> Seleccione Archivo a importar</h5>
                <hr>
                Debe seleccionar un archivo excel además de tener las mismas columnas como se ve en pantalla
                <hr>
                <form action="{{ url('uimport') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-6">
                        <input type="file" id="documento" name="documento" placeholder="seleccione" class="form-control">
                    </div>
                    <hr>
                    <hr>
                    <div class="col-md-6">
                        <button class="btn btn-primary" type="submit" title="importar">Importar</button>
                    </div>
                </form>


                <!--fin formuklarios-->

            </div>
        </div>
    </div>
    <!-- fin modal-->
    {{-- Fin de nidak inoirtacion excel --}}






    <div class="card">
        <div class="card-body">

            <table id="users" class="table table-striped" style="width:100%">
                <thead>


                    <tr>
                        <th>ID</th>
                        <th>C.I.</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Sueldo</th>
                        <th>Cargo</th>
                        <th>Direccion</th>
                        <th>Contacto</th>
                        <th>e-mail</th>
                        {{-- }}  @can('livewire.users.edit')
         --}} <th>roles</th>
                        <th>modificar</th>
                        {{-- @endcan
          @can('livewire.users.destroy')
          --}}<th>eliminar</th>
                        {{-- @endcan --}}
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <th>{{ $user->id }}</th>
                            <td>{{ $user->ci }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->surname }}</td>
                            <td>{{ $user->sueldo }}</td>
                            <td>{{ $user->cargo }}</td>
                            <td>{{ $user->address }}</td>
                            <td>{{ $user->contacts }}</td>
                            <td>{{ $user->email }} </td>
                            {{-- }}  @can('livewire.users.edit') --}}
                            <td>

                                @forelse ($user->roles as $role)
                                    <span class="badge badge-info">{{ $role->name }}</span>
                                @empty
                                    <span class="badge badge-danger">No roles</span>
                                @endforelse
                            </td>
                            </td>

                            <td>
                                <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#Example"
                                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                                Modificar
                            </button> 
                            <div class="collapse" id="Example">
                                <div class="card card-body">
                                    @include('livewire.users.edit')
                                </div>
                            </div>
                                {{-- <a href="{{ route('livewire.users.edit', $user)}}" class='btn btn-primary btn-xs'>modificar</a> --}}
                                {{--<a href="{{ route('livewire.users.edit', $user->id) }}" data-hover="tooltip"
                                    data-placement="top" data-target="#modal-edit-customers{{ $user->id }}"
                                    data-toggle="modal" id="modal-edit"
                                    title="Edit"class='btn btn-primary btn-xs'>Editar</a>
                          --}}  </td>
                            {{-- }} @endcan
          @can('livewire.users.destroy') --}}
                            <td>
                                <form action="{{ route('livewire.users.destroy', $user) }}"method="POST">
                                    @method('delete')
                                    @csrf
                                    <input type="submit" value="Eliminar" class="btn btn-danger btn-xs"onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >
                            </td>
                            {{-- }}  @endcan --}}
                        </tr>




                        <!--<div class="modal" id="modal-edit-customers{{ $user->id }}">
          
          ...modal body .....
          {{ $user->id }}
          
          </div>-->

                        <!-- Modal -->
                        <div class="modal fade" id="modal-edit-customers{{ $user->id }}"tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        ... {{ $user->id }}
                                        @include('livewire.users.edit')

                                    </div>
                                </div>
                            </div>
                        </div>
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
        new DataTable('#users', {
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
