
<body>
<div class="row"style="width:100%">
    <div class="col-sm-12">
      <div class="card">
        <a href="{{route('livewire.states.create') }}" class="btn-btn-primary"> nuevo</a>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-body">
  
  <table id="providers" class="table table-striped" >
    <thead>
     
       
        <tr>
            <th>ID</th>
            <th>state</th>
   
            <th>op</th>
            
        </tr>
      </thead>
    <tbody>
    @foreach($states as $state)
        <tr>
            <th>{{ $state->id }}</th>
            <td>{{ $state->state }}</td>
           
    
            <td><a href="{{ route('livewire.states.edit', $state)}}" class='btn btn-primary btn-xs'>modificar</a>
           
             <form action="{{ route('livewire.states.destroy',$state)}}"method="POST">
            @method('delete')
            @csrf
            <input type="submit" value="Eliminar" class="btn btn-danger btn-xs" onclick="return confirm('¿Seguro que deseas eliminar el dato?')" >
            </td>
     
        </tr>
        @endforeach
    </tbody>
  </table>
    </div>
  </div>

</body>
  
  
  
  <!--final ---Status-->
  