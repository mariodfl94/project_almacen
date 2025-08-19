
<div class="card">
    <div class="card-body">
      <table id="minerals" class="table table-striped" style="width:100%">
        <thead>

            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Sigla</th>
                <th>Color</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($minerals as $mineral)
                <tr>
                    <th>{{ $mineral->id }}</th>
                    <td>{{ $mineral->name }}</td>
                    <td>{{ $mineral->sigla }}</td>
                    <td>{{ $mineral->color }}</td>
                    <td>{{ $mineral->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    </div>
  </div>