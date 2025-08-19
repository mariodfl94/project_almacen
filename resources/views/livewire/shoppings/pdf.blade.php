<div class="card">
    <div class="card-body">
        <table id="shoppings" class="table table-striped" style="width:100%">
            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Fecha</th>
                    <th>Cantidad</th>
                    <th>Costo</th>
                    <th>Proveedor</th>
                    <th>descripcion</th>
                
                </tr>
            </thead>
            <tbody>
                @foreach ($shoppings as $shopping)
                    <tr>
                        <th>{{ $shopping->id }}</th>
                        <td>{{ $shopping->article->name }}</td>
                        {{-- }} <td>{{ $shopping->price}}</td> --}}
                        <td>{{ $shopping->date }}</td>
                        <td>{{ $shopping->amount }}</td>
                        <td>{{ $shopping->costo }}</td>
                        <td>{{ $shopping->provider->name }}</td>
                        <td>{{ $shopping->description }} </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

