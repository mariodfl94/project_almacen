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

            </tr>
        @endforeach
    </tbody>
</table>
