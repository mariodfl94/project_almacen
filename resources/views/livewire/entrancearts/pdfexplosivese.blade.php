<table id="entrancearts" class="table table-striped" style="width:100%">
    <thead>


        <tr>
            <th>ID</th>
            <th>fecha</th>
            <th>time</th>
            <th>amount</th>
            <th>area</th>
            <th>articulo</th>
            <th>descripcion</th>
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
