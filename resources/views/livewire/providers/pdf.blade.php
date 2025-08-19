<table id="providers" class="table table-striped" style="width:100%">
    <thead>


        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>N.I.T.</th>
            <th>DirecciÓn</th>
            <th>Contacto</th>
            <th>Región</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($providers as $provider)
            <tr>
                <th>{{ $provider->id }}</th>
                <td>{{ $provider->name }}</td>
                <td>{{ $provider->nit }}</td>
                <td>{{ $provider->address }}</td>
                <td>{{ $provider->cell }}</td>
                <td>{{ $provider->region }}</td>
                <td>{{ $provider->estatus }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
