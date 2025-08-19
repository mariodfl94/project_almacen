<table id="entrancearts" class="table table-striped" style="width:100%">
    <thead>


        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Cantidad</th>
            <th>Area</th>
            <th>Artículo</th>
            <th>Descripción</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($entrancearts as $entranceart)
            <tr>
                <th>{{ $entranceart->id }}</th>
                <td>{{ $entranceart->date }}</td>
                <td>{{ $entranceart->time }}</td>
                <td>{{ $entranceart->amount }}</td>
                <td>{{ $entranceart->area }}</td>
                <td>{{ $entranceart->name }}</td>
                <td>{{ $entranceart->description }} </td>

            </tr>
        @endforeach
    </tbody>
</table>
