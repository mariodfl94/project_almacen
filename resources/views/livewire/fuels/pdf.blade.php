<div class="card">
    <div class="card-body">

        <table id="fuels" class="table table-striped" style="width:100%">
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

                    @can('livewire.fuels.edit')
                        <th>modificar</th>
                    @endcan
                    @can('livewire.fuels.destroy')
                        <th>eliminar</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @foreach ($fuels as $fuel)
                    <tr>
                        <th>{{ $fuel->id }}</th>
                        <td>{{ $fuel->name }}</td>
                        {{-- }} <td>{{ $fuel->price}}</td> --}}
                        <td>{{ $fuel->area }}</td>
                        <td>{{ $fuel->stock }}</td>
                        <td>{{ $fuel->status }}</td>
                        <td>{{ $fuel->cant_max }}</td>
                        <td>{{ $fuel->description }} </td>


                        @can('livewire.fuels.edit')
                            <td><a href="{{ route('livewire.fuels.edit', $fuel) }}"
                                    class='btn btn-primary btn-xs'>modificar</a>

                            </td>
                        @endcan
                        @can('livewire.fuels.destroy')
                            <td>
                                <form action="{{ route('livewire.fuels.destroy', $fuel) }}"method="POST">
                                    @method('delete')
                                    @csrf
                                    <input type="submit" value="Eliminar" class="btn btn-danger btn-xs" onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >
                            </td>
                        @endcan
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>