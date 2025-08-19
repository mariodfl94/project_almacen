@extends('adminlte::page')

@section('title', 'Entregas')

@section('content_header')
    <h1>devolucion de equipamiento</h1>
@stop


@section('content')
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="#profile" class="nav-link" href="#">Herramientas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.entrancearts.index') }}" class="nav-link">Entradas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.index') }}" class="nav-link">Salidas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.dev') }}" class="nav-link disabled"
                        href="#">Devoluciones</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.deliveryarts.demanda') }}" class="nav-link" href="#">Demanda</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('livewire.brands.index') }}" class="nav-link" href="#">Marcas</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('livewire.categories.index') }}" class="nav-link" href="#">Categorias</a>
                </li>
            </ul>
        </div>
    </nav>


    @if (session('mensaje'))
        <div class='alert alert-danger'>
            <strong>{{ session('mensaje') }}</strong>
        </div>
    @endif


    <!--
    <p>
      <a class="btn btn-primary" data-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1">Toggle first element</a>
      <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#multiCollapseExample2" aria-expanded="false" aria-controls="multiCollapseExample2">Toggle second element</button>
      <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#multiCollapseExample3" aria-expanded="false" aria-controls="multiCollapseExample3">Toggle both elements</button>
    </p>
    <div class="row">
      <div class="col">
        <div class="collapse multi-collapse" id="multiCollapseExample1">
          <div class="card card-body">
     
      </div>
        </div>
      </div>
      <div class="col">
        <div class="collapse multi-collapse" id="multiCollapseExample2">
          <div class="card card-body">
     
          </div>
        </div>
      </div>
      <div class="col">
        <div class="collapse multi-collapse" id="multiCollapseExample2">
          <div class="card card-body">
           
          </div>
        </div>
      </div>
    </div>
    -->









    {{--
@can('livewire.deliveryarts.create')
<div class="row">
  <div class="col-sm-6">
    <div class="card">
      <a href="{{ route('livewire.deliveryarts.create') }}" class="btn-btn-primary"> nuevo</a>
    </div>
  </div>
</div>
@endcan --}}


    <div class="card">
        <div class="card-body">
            <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#collapseExample"
                aria-expanded="false" aria-controls="collapseExample"><span class="fab fa-dochub"></span>
                Nuevo
            </button>
            <a href="{{ route('livewire.tools.create') }}" class="btn btn-primary" role="button" aria-disabled="true"><span
                    class="fab fa-dochub"></span> Nuevo</a>
            <a href="{{ route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                    class="far fa-file-excel"></span> Importar Excel</a>
            <a href="{{ route('livewire.tools.create') }}" class="btn btn-success" role="button" aria-disabled="true"><span
                    class="far fa-file-excel"></span> Exportar Excel</a>
            <a href="{{ route('livewire.tools.create') }}" class="btn btn-danger" role="button" aria-disabled="true"><span
                    class="far fa-file-pdf"></span> Exportar Pdf</a>

            <hr />


            <table id="deliveryarts" class="table table-striped" style="width:100%">
                <thead>


                    <tr>
                        <th>ID</th>
                        <th>fecha entrada</th>

                        <th>trabajador</th>
                        <th>articulo</th>
                        <th>cantidad</th>
                        <th>fecha devolucion</th>
                        <th>Dias faltantes</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($deliveryarts as $deliveryart)
                        <tr>
                            <th>{{ $deliveryart->id }}</th>
                            <td>{{ $deliveryart->date_ent }}</td>
                            <td>{{ $deliveryart->user->name }}</td>
                            <td>{{ $deliveryart->article->name }}</td>
                            <td>{{ $deliveryart->amount }} </td>
                            <td>{{ $deliveryart->date_dev }} </td>

                            <?php
          //fecha actual
             $carbon = new \Carbon\Carbon();
              $now=$carbon::now()->format('Y-m-d');
            //fecha de tabla

              $fechaAntigua  = $deliveryart->date_dev;
            //  $venciof = $carbon::parse($fechaAntigua)->format('Y-m-d');
              $venciof=$carbon::parse($deliveryart->date_dev);
           //resta
              $cantidadDias = $venciof->diffInDays($now);
              $valorMin = 0 ;

            $valoref=$carbon::parse($deliveryart->date_ent);
            $valormf =$carbon::parse($deliveryart->date_dev);
            $now =$carbon::parse($now);

            $valorMax = $valormf->diffInDays($valoref);

            $valorObtenido =  $now->diffInDays($valormf);
echo $valorObtenido;

              if ($valorObtenido>$valorMax) {
                ?>
                            <td>
                                <div class="progress-bar progress-bar-striped bg-danger progress-bar-nuby progress-bar-striped active"
                                    role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>"
                                    aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>"
                                    style="width: 100%">
                                    <?php echo $valorObtenido; ?>
                                </div>
                            </td>
                            <?php    
              }
             if($valorObtenido<$valorMax){
                     
                      ?>

                            <td>
                                <div class="progress-bar progress-bar-striped bg-success progress-bar-striped active"
                                    role="progressbar" aria-valuenow="<?php echo $valorObtenido; ?>"
                                    aria-valuemin="<?php echo $valorMin; ?>" aria-valuemax="<?php echo $valorMax; ?>"
                                    style="width: <?php echo ($valorObtenido * 100) / $valorMax; ?>%">
                                    <?php echo '<font color="white">' . $valorObtenido . '</font>'; ?>
                                </div>
                            </td>
                            <?php
}
?>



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

    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="/resources/js/app.js"></script>
    <script src="/resources/js/bootstrap.js"></script>
    <script>
        var table = new DataTable('#deliveryarts', {
            language: {
                url: '//cdn.datatables.net/plug-ins/2.0.3/i18n/es-ES.json',
            },
        });
    </script>
@endsection
