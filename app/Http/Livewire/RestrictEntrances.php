<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\restrict_entrance;
use App\Models\article;
use App\Models\provider;
use Illuminate\Http\Request;
class RestrictEntrances extends Component
{
   
  public function index()
  {
    $restrict_entrances = restrict_entrance::all();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.restrict_entries.restrict-entrances', compact('restrict_entrances','provider','article'));
  }

  public function create()
  {
    $restrict_entrances = new restrict_entrance();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');

    return view('livewire.restrict_entrances.create', compact('restrict_entrances', 'article', 'provider'));
  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new restrict_entranceExport, 'compras.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf()
  {
    //return view('livewire.areas.pdf');

    $restrict_entrances = restrict_entrance::all();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.restrict_entrances.pdf', compact('restrict_entrances', 'article', 'provider'));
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
    $restrict_entrance = new restrict_entrance();
    $restrict_entrance->cant_min = $request->cant_min;
    $restrict_entrance->cant_max = $request->cant_max;
    $restrict_entrance->article = $request->article;
    $restrict_entrance->save();
 
   //** $restrict_entrances = restrict_entrance::create($request->all());

    //ver monto a aumentar      
   // $mount_max = request('amount');
    //ver id del articulo a umentar
  //  $id_article = request('id_article');


    //consulta de 
   /* $amounttable = DB::table('articles')
      ->where('articles.id', '=', $id_article);
    //incrementa el stock 
    $amounttable->increment('stock', $mount_max);*/

    toastr()->success('La restriccion se insertó correctamente!', 'Correcto');
    /*SELECT articles.id
    FROM articles
    INNER JOIN restrict_entrances ON articles.id = restrict_entrances.id_article;*/

    //   $restrict_entrances->update_stpck
    //redireccionar
    return back();//redirect()->route('livewire.restrict_entrances.index', $restrict_entrance);//->with('mensaje', 'restrict_entrance CREADA');
    //  return redirect($id);
  }
  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    //registros de 1 mas a detalle
    $restrict_entrance = restrict_entrance::find($id);
    return view('livewire.restrict_entrances.show')->with('restrict_entrance', $restrict_entrance);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(restrict_entrance $restrict_entrance)
  {
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');

    return view('livewire.restrict_entrances.edit', compact('restrict_entrance', 'provider', 'article'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, restrict_entrance $restrict_entrance)
  {

    $restrict_entrance = new restrict_entrance();
    $restrict_entrance->article = $request->article;
    $restrict_entrance->date = $request->date;
    $restrict_entrance->amount = $request->amount;
    $restrict_entrance->cost_un = $request->cost_un;
    $restrict_entrance->cost_to = $request->amount*$request->cost_un;
    $restrict_entrance->id_provider = $request->id_provider;
    $restrict_entrance->description = $request->description;

  //  $restrict_entrance->save();

    //  return $articulo;
    $restrict_entrance->update($request->all());     //redireccionar  y mensaje

    toastr()->success('La restriccion se modificó correctamente!', 'Correcto');
    return back();//redirect()->route('livewire.restrict_entrances.index', $restrict_entrance);//->with('mensaje', 'EL restrict_entrance SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(restrict_entrance $restrict_entrance)
  {
    $restrict_entrance->delete();

    toastr()->success('La restriccion se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.restrict_entrances.index', $restrict_entrance);//->with('mensaje', 'EL restrict_entrance SE ELIMINO');

  }

  public function indexppm()
  {
    $restrict_entrances = restrict_entrance::all();
    $provider = provider::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.restrict_entrances.ppm', compact('restrict_entrances','provider','article'));
  }



  public function restrict_entrance1()
  {
    $restrict_entrances = restrict_entrance::select('restrict_entrances.id', 'restrict_entrance', 'cant_max', 'stores.name', 'restrict_entrances.description')
      ->join('stores', 'restrict_entrances.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.restrict_entrances.restrict_entrance1', compact('restrict_entrances'));
    //  return view('livewire.restrict_entrances.restrict_entrance1');
  }
}
