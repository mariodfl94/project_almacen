
<table id="deliverypuls" class="table table-striped" style="width:100%">
    <thead>
     
       
        <tr>
            <th>ID</th>
            <th>fecha entrada</th>
            <th>hora</th>
            <th>trabajador</th>
            <th>articulo</th>
            <th>cantidad</th>
    
            <th>description</th>
  
        </tr>
      </thead>
    <tbody>
    @foreach($deliverypuls as $deliverypul)
        <tr>
            <th>{{ $deliverypul->id }}</th>
            <td>{{ $deliverypul->date_ent }}</td>
            <td>{{ $deliverypul->time}}</td>
            <td>{{ $deliverypul->user->name }}</td>
            <td>{{ $deliverypul->article->name }}</td>
            <td>{{ $deliverypul->amount }} </td>
  
            <td>{{ $deliverypul->description }} </td>
           
        </tr>
        @endforeach
    </tbody>
  </table>