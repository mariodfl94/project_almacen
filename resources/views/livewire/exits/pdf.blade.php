
<table id="exits" class="table table-striped" style="width:100%">
    <thead>
     
       
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Cantidad</th>
            <th>Destino</th>
            <th>Almacen</th>
            <th>Volqueta</th>
            <th>Descripcion</th>
          
        </tr>
      </thead>
    <tbody>
    @foreach($exits as $exit)
        <tr>
            <th>{{ $exit->id }}</th>
            <td>{{ $exit->date }}</td>
            <td>{{ $exit->amount}}</td>
            <td>{{ $exit->destiny}}</td>
            <td>{{ $exit->area->area}}</td>
            <td>{{ $exit->dumpdrunks->plate}}</td>
            <td>{{ $exit->description}}</td>
          
        
        </tr>
        @endforeach
    </tbody>
  </table>