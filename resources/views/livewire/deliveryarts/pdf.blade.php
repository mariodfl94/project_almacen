<table id="deliveryarts" class="table table-striped" style="width:100%">
    <thead>


        <tr>
            <th>ID</th>
            <th>fecha entrada</th>
            <th>hora</th>
            <th>trabajador</th>
            <th>articulo</th>
            <th>cantidad</th>
            <th>fecha devolucion</th>
            <th>descripcion</th>

        </tr>
    </thead>
    <tbody>
        @foreach ($tools as $deliveryart)
            <tr>
                <th>{{ $deliveryart->id }}</th>
                <td>{{ $deliveryart->date_ent }}</td>
                <td>{{ $deliveryart->time }}</td>
                <td>{{ $deliveryart->name }}</td>
                <td>{{ $deliveryart->name }}</td>
                <td>{{ $deliveryart->amount }} </td>
                <td>{{ $deliveryart->date_dev }} </td>
                <td>{{ $deliveryart->description }} </td>

            </tr>
        @endforeach
    </tbody>
</table>
