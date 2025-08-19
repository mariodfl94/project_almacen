        <table id="fuels" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha Entrada</th>
                    <th>Hora</th>
                    <th>Trabajador</th>
                    <th>Artículo</th>
                    <th>Cantidad</th>
                    <th>Fecha Devolución</th>
                    <th>Descripción</th>
                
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
