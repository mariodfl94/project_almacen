<table id="drivers" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Marca</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($brands as $brand)
            <tr>
                <th>{{ $brand->id }}</th>
                <td>{{ $brand->brand }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
