<div class="card">
    <div class="card-body">



        <table id="devs" class="table table-striped" style="width:100%">
            <thead>

                <tr>
                    <th>ID</th>
                    <th>nombre</th>
                    {{-- <th>precio</th> --}}
                    <th>Fecha Prestamo</th>
                    <th>Fecha Devolución</th>
                    <th>Descripción</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($devs as $dev)
                    <tr>
                        <th>{{ $dev->id }}</th>
                        <td>{{ $dev->name }}</td>
                        {{-- }} <td>{{ $dev->price}}</td> --}}
                        <td>{{ $dev->date_ent }}</td>
                        <td>{{ $dev->date_dev }}</td>
                        <td>{{ $dev->description }}</td>



                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
