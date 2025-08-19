{!! Form::open(['route' => 'livewire.shoppings.store', 'method' => 'STORE', 'files' => true, 'role' => 'form']) !!}
{!! Form::label('date_d[]', 'fecha:', ['class' => 'negrita']) !!}
{!! Form::date('date_d[]', null, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de date',
    'required' => 'required',
]) !!}
@error('date_d[]')
    <span class='text-danger'>{{ $message }}</span>
@enderror
{!! Form::label('date_e[]', 'fecha:', ['class' => 'negrita']) !!}
{!! Form::date('date_e[]', null, [
    'class' => 'form-control',
    'placeholder' => 'Nombre de date',
    'required' => 'required',
]) !!}
@error('date_e[]')
    <span class='text-danger'>{{ $message }}</span>
@enderror
<table id="shoppings" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Cantidad</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($shoppings as $shopping)
            <td>{{ $shopping->article }}</td>
            <td> @php
                $i = 0;
            @endphp
                <select name="conservancy">
                    @while ($i < $shopping->amount)
                        @php
                            $i++;
                        @endphp
                        {
                        <option value="{{ $i }}">{{ $i }}</option>

                        }
                    @endwhile
                </select>
            </td>
            </tr>
        @endforeach

    </tbody>
</table>*
<button type="submit" class="btn btn-primary" >
    Enviar
</button>
{!! Form::close() !!}
{{-- @php
//$ud = $request->query('id');
<
$active = []; 

foreach ($_POST['id'] as $opcion) {
   if ($option) {
      $active[$opcion] = 1;
      echo 'asas';//
   }else{
      $active[$opcion] = 0;
   }
}
/*
foreach($ud as $id){
    $shoppings= App\Models\shopping;
$returnse = $shopping::select('*')->where('shoppings.id', '=', $ud[1])->get();
echo $returnse;*/


@endphp --}}

{{-- }
<table id="shoppings" class="table table-striped" style="width:100%">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Cantidad</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($shoppings as $shopping)
                <td>{{ $shopping->article }}</td>
                <td>{{ $shopping->amount }}</td>
            </tr>
        @endforeach
    
    </tbody>
</table>*/ --}}
