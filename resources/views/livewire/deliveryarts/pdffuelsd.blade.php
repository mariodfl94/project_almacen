<div class="card">
    <div class="card-body">

        <table id="fuels" class="table table-striped" style="width:100%">
            <thead>



                <tr>
                    <th>ID</th>
                    <th>fecha entrada</th>
                    <th>hora</th>
                    <th>trabajador</th>
                    <th>articulo</th>
                    <th>cantidad</th>
                    <th>fecha devolucion</th>
                    <th>description</th>
                
                </tr>
            </thead>
            <tbody>
                @foreach ($deliveryarts as $deliveryart)
                    <tr>
                        <th>{{ $deliveryart->id }}</th>
                        <td>{{ $deliveryart->date_ent }}</td>
                        <td>{{ $deliveryart->time }}</td>
                        <td>{{ $deliveryart->name }}</td>
                        <td>{{ $deliveryart->names }}</td>
                        <td>{{ $deliveryart->amount }} </td>
                        <td>{{ $deliveryart->date_dev }} </td>
                        <td>{{ $deliveryart->description }} </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
