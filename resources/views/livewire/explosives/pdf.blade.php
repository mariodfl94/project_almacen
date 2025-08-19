<table id="explosives" class="table table-striped" style="width:100%">
    <thead>

        <tr>
            <th>ID</th>
            <th>nombre</th>
            {{-- <th>precio</th> --}}
            <th>area</th>
            <th>stock</th>
            {{-- }} <th>Cntidad Maxima</th> --}}
            <th>Estado</th>
            <th>Cantidad</th>
            <th>descripcion</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($explosives as $explosive)
            <tr>
                <th>{{ $explosive->id }}</th>
                <td>{{ $explosive->name }}</td>
                {{-- }} <td>{{ $explosive->price}}</td> --}}
                <td>{{ $explosive->id_area }}</td>
                <td>{{ $explosive->stock }}</td>
                <td>{{ $explosive->cant_max }}</td>



                <td>{{ $explosive->description }} </td>

            </tr>
        @endforeach
    </tbody>
</table>