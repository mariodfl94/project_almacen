<html>
    <body>
   <!--     <img src="assets/rrr.png" alt=""  width="50px" height="50px">-->
     
<h2><center>Areas</center></h2>

<table border='1',id="areas" class="table table-striped" style="width:100%">
  
    <thead>
   
     
      <tr class="tt">
          <th>ID</th>
          <th>Area</th>
          <th>Cantidad maxima</th>
          <th>Almacen</th>
          <th>Descripcion</th>
        
      </tr>
    </thead>
  <tbody>
  @foreach($areas as $area)
      <tr>
          <th class="tt">{{ $area->id }}</th>
          <td>{{ $area->area }}</td>
          <td>{{ $area->cant_max}}</td>
          <td>{{ $area->store->name }}</td>
          <td>{{ $area->description }} </td>
     
      </tr>
      @endforeach
  </tbody>
</table>
<style type="text/css">
tr.tt {
    background-color: lightblue;
  }
  th.tt {
    background-color: lightblue;
  }
  </style>
  </div>
</div>
    </body>
</html>