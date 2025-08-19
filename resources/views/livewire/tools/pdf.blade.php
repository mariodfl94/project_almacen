
<table id="tools" class="table table-striped" style="width:100%">
    <thead>

        <tr>
            <th>ID</th>
            <th>nombre</th>
            {{-- <th>precio</th> --}}
            <th>area</th>
            <th>stock</th>
            {{-- }} <th>Cntidad Maxima</th> --}}
            <th>Estado</th>
            <th>Cantidad Maxima</th>
            <th>descripcion</th>

        </tr>
    </thead>
    <tbody>
        @foreach ($tools as $tool)
            <tr>
                <th>{{ $tool->id }}</th>
                <td>{{ $tool->name }}</td>
                {{-- }} <td>{{ $tool->price}}</td> --}}
                <td>{{ $tool->id_area }}</td>
                <td>{{ $tool->stock }}</td>
                <td>{{$tool->status}}</td>
                <td>{{ $tool->cant_max }}</td>
                <td>{{ $tool->description }} </td>

            </tr>
        @endforeach
    </tbody>
</table>