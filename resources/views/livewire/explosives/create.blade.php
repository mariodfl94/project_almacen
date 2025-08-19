{!! Form::open(['route' => 'livewire.explosives.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}

{!! Form::label('name', 'Nombre:', ['class' => 'negrita']) !!}
{!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Nombre', 'required' => 'required']) !!}
@error('name')
    <span class='text-danger'>{{ $message }}</span>
@enderror
{{--}}
{!! Form::label('price', 'Precio:', ['class' => 'negrita']) !!}
{!! Form::text('price', null, ['class' => 'form-control', 'placeholder' => 'Precio', 'required' => 'required']) !!}
@error('price')
    <span class='text-danger'>{{ $message }}</span>
@enderror
--}}
{!! Form::label('stock', 'Stock:', ['class' => 'negrita']) !!}
{!! Form::number('stock', null, ['class' => 'form-control', 'placeholder' => 'Stock', 'required' => 'required']) !!}
@error('stock')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('Cantidad máxima', 'Cantidad máxima:', ['class' => 'negrita']) !!}
{!! Form::number('cant_max', null, [
    'class' => 'form-control',
    'placeholder' => 'Cantidad máxima',
    'required' => 'required',
]) !!}
@error('cant_max')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('id_area', 'Area:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_area', $area, '',[
    'class' => 'form-control',
    'placeholder' => 'Nombre de Area',
    'required' => 'required',
]) !!}
@error('id_area')
    <span class='text-danger'>{{ $message }}</span>
@enderror
{{--<br>
{!! Form::label('Estado', 'Estado:', ['class' => 'negrita']) !!}
{!! Form::select('status',['Disponible' => 'Disponible','Reparación'=>'Reparación','Espera'=>'Espera','Prestado'=>'Prestado','Baja'=>'Baja'],'Disponible',['class'=>'form-control','placeholder'=>'Seleccione Estado']) !!}

@error('status')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>--}}
{!! Form::label('id_brand', 'Marca:', ['class' => 'negrita']) !!}
<br> {!! Form::select('id_brand', $brand, '',[
    'class' => 'form-control',
    'placeholder' => 'Marca',
    'required' => 'required',
]) !!}
@error('id_brand')
    <span class='text-danger'>{{ $message }}</span>
@enderror


{!! Form::label('id_category', 'Categoria:', ['class' => 'negrita']) !!}
{!! Form::select('id_category', $category, '',[
    'class' => 'form-control',
    'placeholder' => 'Categoria',
    'required' => 'required',
]) !!}
@error('id_category')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<br>

{!! Form::label('unidad', 'unidad:', ['class' => 'negrita']) !!}
{!! Form::text('unidad', null, ['class' => 'form-control', 'placeholder' => 'unidad']) !!}
@error('vencity')
    <span class='text-danger'>{{ $message }}</span>
@enderror

{!! Form::label('vencity', 'vencity:', ['class' => 'negrita']) !!}
{!! Form::date('vencity', null, [
    'class' => 'form-control',
    'placeholder' => 'vencity',
    'required' => 'required',
]) !!}




{!! Form::label('description', 'Descripción:', ['class' => 'negrita']) !!}
<br>
{{ Form::textarea('description', null, ['placeholder' => 'Ingresa una descripción aqui...']) }}


<br>
{!! Form::submit('Guardar', ['class' => 'btn btn-primary']) !!}
{!! Form::close() !!}



















{{-- }}

{!! Form::open(['route'=>'livewire.explosives.store', 'method'=>'STORE', 'files' => true, 'role' => 'form']) !!}
    
<div class="form-row">
    <div class="form-group col-md-4">
    {!! Form::label('name', 'Nombre:', array('class' => 'negrita')) !!}
    {!! Form::text('name',null,['class'=>'form-control', 'placeholder'=>'Nombre', 'required' => 'required']) !!}
    @error('name')
        <span class='text-danger'>{{ $message }}</span>
    @enderror
</div>
    <div class="form-group col-md-4">
    {!! Form::label('type', 'Tipo', array('class' => 'subrayado')) !!} 
    {!! Form::text('type',null,['class'=>'form-control', 'placeholder'=>'tipo', 'required' => 'required']) !!}
    @error('type')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
</div>
    <div class="form-group col-md-4">
    {!! Form::label('amount_t', 'Cantidad Maxima:', array('class' => 'subrayado')) !!} 
    {!! Form::text('amount_t',null,['class'=>'form-control', 'placeholder'=>'Cantidad Maxima', 'required' => 'required']) !!}
    @error('amount_t')
    <span class='text-danger'>{{ $message }}</span>
    @enderror
</div>
 </div>

    {!! Form::label('description', 'Descripción:', array('class' => 'negrita')) !!}
    <br>
    {!! Form::textarea('description', null, ['id' => 'description', 'rows' => 4, 'cols' => 30, 'style' => 'resize:none']) !!}

    
    <br>
    {!! Form::submit('Guardar',['class'=>'btn btn-primary']) !!}
    {!! Form::close() !!}
--}}




{{--
    $article = new article();
    $article->name = $request->name;
    $article->price = $request->price;
    $article->stock = $request->stock;
    $article->cant_max = $request->cant_max;
    $article->id_area = $request->id_area;
    $article->id_status = $request->id_status;
    $article->id_brand = $request->id_brand;
    $article->id_category = $request->id_category;
    $article->description = $request->description;
    $article->save();

    $idAreaRecienGuardada = $article->id;
    //  echo($idAreaRecienGuardada);
    $explosives = new explosive();
    $explosives->unidad = $request->unidad;
    $explosives->vencity = $request->vencity;
//$explosives->material = $request->material;
    $explosives->id_article = $article->id;

    $explosives->save(); --}}
