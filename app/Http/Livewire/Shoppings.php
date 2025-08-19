<?php

namespace App\Http\Livewire;

use App\Models\article;
use App\Models\shopping;
use App\Models\provider;
use Livewire\Component;
use Illuminate\Http\Request;

use Illuminate\Database\Query;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\shoppingExport;
use App\Imports\shoppingImport;

class Shoppings extends Component
{
  public function importar(Request $request){

    $file =$request->file('import_file');
   // dd($file);
    Excel::import(new shoppingImport,$file);
  }
  public function index()
  {
    $shoppings = shopping::all();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.shoppings.shoppings', compact('shoppings', 'provider', 'article'));
  }

  public function create()
  {
    $shoppings = new shopping();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');

    return view('livewire.shoppings.create', compact('shoppings', 'article', 'provider'));
  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new shoppingExport, 'compras.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf()
  {
    //return view('livewire.areas.pdf');

    $shoppings = shopping::all();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.shoppings.pdf', compact('shoppings', 'article', 'provider'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $shopping = new shopping();
    $shopping->article = $request->article;
    $shopping->date = $request->date;
    $shopping->amount = $request->amount;
    $shopping->cost_un = $request->cost_un;
    $shopping->cost_to = $request->amount * $request->cost_un;
    $shopping->id_provider = $request->id_provider;
    $shopping->description = $request->description;

    $shopping->save();

    //** $shoppings = shopping::create($request->all());

    //ver monto a aumentar      
    // $mount_max = request('amount');
    //ver id del articulo a umentar
    //  $id_article = request('id_article');


    //consulta de 
    /* $amounttable = DB::table('articles')
       ->where('articles.id', '=', $id_article);
     //incrementa el stock 
     $amounttable->increment('stock', $mount_max);*/

    toastr()->success('La compra se insertó correctamente!', 'Correcto');
    /*SELECT articles.id
    FROM articles
    INNER JOIN shoppings ON articles.id = shoppings.id_article;*/

    //   $shoppings->update_stpck
    //redireccionar
    return redirect()->route('livewire.shoppings.index', $shopping);//->with('mensaje', 'shopping CREADA');
    //  return redirect($id);
  }



  public function view_shoppings(Request $request)
  { //dd($request);
    $ud = $request->query('id');
$i=0;
    foreach($ud as $id){
    $shoppings[] = shopping::select('*')->where('shoppings.id', '=', $ud[$i])->first();
    $i++;
    
  //  return $shoppings;  
  }return view('livewire.shoppings.form')->with('shoppings', $shoppings);
  
  
//    
  }



  public function show($id)
  {
    //registros de 1 mas a detalle
    $shopping = shopping::find($id);
    return view('livewire.shoppings.show')->with('shopping', $shopping);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(shopping $shopping)
  {
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');

    return view('livewire.shoppings.edit', compact('shopping', 'provider', 'article'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, shopping $shopping)
  {

    $shopping = new shopping();
    $shopping->article = $request->article;
    $shopping->date = $request->date;
    $shopping->amount = $request->amount;
    $shopping->cost_un = $request->cost_un;
    $shopping->cost_to = $request->amount * $request->cost_un;
    $shopping->id_provider = $request->id_provider;
    $shopping->description = $request->description;

    //  $shopping->save();

    //  return $articulo;
    $shopping->update($request->all());     //redireccionar  y mensaje

    toastr()->success('La compra se modificó correctamente!', 'Correcto');
    return redirect()->route('livewire.shoppings.index', $shopping);//->with('mensaje', 'EL shopping SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(shopping $shopping)
  {
    $shopping->delete();

    toastr()->success('La compra se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.shoppings.index', $shopping);//->with('mensaje', 'EL shopping SE ELIMINO');

  }

  public function indexppm()
  {
    $shoppings = shopping::all();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.shoppings.ppm', compact('shoppings', 'provider', 'article'));
  }



  public function shopping1()
  {
    $shoppings = shopping::select('shoppings.id', 'shopping', 'cant_max', 'stores.name', 'shoppings.description')
      ->join('stores', 'shoppings.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.shoppings.shopping1', compact('shoppings'));
    //  return view('livewire.shoppings.shopping1');
  }
}
