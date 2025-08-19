<table id="products" class="table table-striped" style="width:100%">
    <thead>


        <tr>
            <th>ID</th>
            <th>nombre</th>
            <th>precio</th>
            <th>area</th>
            <th>stock</th>
            <th>Cantidad Máxima</th>


            <th>descripción</th>

        </tr>
    </thead>
    <tbody>
        @foreach ($products as $product)
            <tr>
                <th>{{ $product->id }}</th>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->id_area }}</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->cant_max }}</td>
                <td>{{ $product->description }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
