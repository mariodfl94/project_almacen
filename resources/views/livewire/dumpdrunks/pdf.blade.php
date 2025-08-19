
<table id="dumpdrunks" class="table table-striped" style="width:100%">
    <thead>
     
       
        <tr>
            <th>ID</th>
            <th>Placa</th>
            <th>Marca</th>
            <th>Color</th>
            <th>Modelo</th>
            <th>Capacidad</th>
            <th>Chofer</th>
        </tr>
      </thead>
    <tbody>
    @foreach($dumpdrunks as $dumpdrunk)
        <tr>
            <th>{{ $dumpdrunk->id }}</th>
            <td>{{ $dumpdrunk->plate }}</td>
            <td>{{ $dumpdrunk->brand}}</td>
            <td>{{ $dumpdrunk->color }}</td>
            <td>{{ $dumpdrunk->model }}</td>
            <td>{{ $dumpdrunk->capacity }} </td>
            <td>{{ $dumpdrunk->driver->name }}</td>
           
        </tr>
        @endforeach
    </tbody>
  </table>