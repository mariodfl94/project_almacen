
<table id="entries" class="table table-striped" style="width:100%">
    <thead>
     
       
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Cantidad </th>
            <th>Mineral</th>
            <th>Almacen</th>
            <th>Descripcion</th>
            
        </tr>
      </thead>
    <tbody>
    @foreach($entries as $entry)
        <tr>
            <th>{{ $entry->id }}</th>
            <td>{{ $entry->date }}</td>
            <td>{{ $entry->amount}}</td>
            <td>{{ $entry->mineral->name }}</td>
            <td>{{ $entry->area->area }}</td>
            <td>{{ $entry->description }} </td>
           
        </tr>
        @endforeach
    </tbody>
  </table>