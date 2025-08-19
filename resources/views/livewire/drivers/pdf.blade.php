
<table id="drivers" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>C.I.</th>
            <th>Nombres</th>
            <th>Apellidos</th>
            <th>Direccion</th>
            <th>Contacto</th>
            <th>Salario</th>
           </tr>
      </thead>
    <tbody>
    @foreach($drivers as $driver)
        <tr>
            <th>{{ $driver->id }}</th>
            <td>{{ $driver->ci }}</td>
            <td>{{ $driver->name}}</td>
            <td>{{ $driver->lastname }}</td>
            <td>{{ $driver->address }}</td>
            <td>{{ $driver->phone }} </td>
            <td>{{ $driver->salary }}</td>
        </tr>
@endforeach
    </tbody>
  </table>