<form action="{{ route('livewire.shoppings.import') }}" method="POST" enctype="multipart/form-data" id="upload-file">
    @csrf

    <dev>
        <input type="file" class="form-control" name="import_file" id="import_file">
    </dev>
    <button type="submit" class="btn btn-primary" onclick ="ValidarArchivo()">Insertar archivos</button>

</form>
<script>
    function ValidarArchivo()
    {
       var validar = document.getElementById("import_file").value;
      console.log('pika ')
    
       if(validar== '') {
        console.log('pika  pika')
        event.preventDefault();
       alert("No existe ningun archivo seleccionado");
    }
}
    </script>