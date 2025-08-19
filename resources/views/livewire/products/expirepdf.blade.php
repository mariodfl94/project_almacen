
<table id="expires" class="table table-striped" style="width:100%">
    <thead>
     
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Stock</th>
            <th>Vencimiento</th>
            <th>Estado</th>  
        </tr>
      </thead>
    <tbody>
    @foreach($expires as $expire)
        <tr>
            <th>{{ $expire->id }}</th>
            <td>{{ $expire->name }}</td>
            <td>{{ $expire->stock}}</td>
            <td>{{ $expire->vencity}}</td>
            @php
            //fecha actual
               $carbon = new \Carbon\Carbon();
                $now=$carbon::now()->format('Y-m-d');
              //fecha de tabla
  
                $fechaAntigua  = $expire->vencity;
             //resta
                $cantidadDias = $fechaAntigua->diffInDays($now);
                  if($cantidadDias<=5){
                      echo "<th style='background-color:#CB4335 ;color:#fff;'><h5>Dias de expiracion: $cantidadDias  </h5></th>";
                  }elseif($cantidadDias>5 && $cantidadDias<=15){
                echo "  <th style='background-color:#D68910;;color:#fff;'> <h5>Dias de expiracion: $cantidadDias  </h5>  </th>";
                  }elseif($cantidadDias>15 ){
                echo "  <th style='background-color:#2ECC71;;color:#fff;'> <h5>Dias de expiracion: $cantidadDias  </h5>  </th>";
                  }
            @endphp
            
  
        </tr>
        @endforeach
    </tbody>
  </table>