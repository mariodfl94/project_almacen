<?php

namespace App\Http\Livewire;

use App\Models\explosive;
use App\Models\article;
use Illuminate\Http\Request;
use App\Models\area;
use App\Models\brand;
use App\Models\state;
use App\Models\category;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\explosiveExport;
use App\Imports\explosiveImport;
use Barryvdh\DomPDF\Facade\Pdf;

class Explosives extends Component
{    
  public function index()
  { 
    $brand = brand::pluck('brand','id');
    $area = area::pluck('area', 'id');
   // $articl = state::pluck('state','id');
    $category = category::pluck('categories','id');
    $explosives = explosive::select('explosives.id','articles.name','categories.categories','areas.area'
    ,'brands.brand','explosives.unidad','articles.cant_max','articles.stock','articles.status','articles.description')
      ->join('articles', 'explosives.id_article', '=', 'articles.id')
      ->join('brands', 'articles.id_brand', '=', 'brands.id')
      ->join('categories', 'articles.id_category', '=', 'categories.id')
      ->join('areas', 'articles.id_area', '=', 'areas.id')
      ->get();//dd($explosives);
    return view('livewire.explosives.explosives', compact('explosives','area','category','brand'));
  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new explosiveExport, 'explosivos.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf()
  {
    $explosives = explosive::select('explosives.id','articles.name','categories.categories','areas.area'
    ,'brands.brand','explosives.unidad','articles.cant_max','articles.stock','articles.status','articles.description')
      ->join('articles', 'explosives.id_article', '=', 'articles.id')
      ->join('brands', 'articles.id_brand', '=', 'brands.id')
      ->join('categories', 'articles.id_category', '=', 'categories.id')
      ->join('areas', 'articles.id_area', '=', 'areas.id')
      ->get();//dd($explosives);
    $pdf = Pdf::loadView('livewire.explosives.pdf', compact('explosives'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }


  public function create()
  {
    $explosives = new explosive();
    //     $store=store::pluck('name','id');
    $user =//::pluck('area','id'); 
      $articles = article::pluck('name', 'id');
    // $article=article::pluck('name','id');
    return view('livewire.explosives.create', compact('explosives', 'articles'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */

  public function store(Request $request)
  {
    $article = new article();
    $article->name = $request->name;
    $article->price = $request->price;
    $article->stock = $request->stock;
    $article->cant_max = $request->cant_max;
    $article->id_area = $request->id_area;
    $article->status = 'Disponible';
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

    $explosives->save();
    //retorna vista depeticion
    // return $idAreaRecienGuardada;

    //todo del request
    // $articles=article::create($request->all());   
    //redireccionar

    toastr()->success('El explosivo se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.explosives.index', $explosives);//->with('mensaje', 'explosive CREADA');
  }
  /*public function store(Request $request)
  {
    $request->validate(
      [
        'id',
        'unidad',
        'vencity',
        'id_article'

      ]
    );
    //retorna vista depeticion
    //  return $request->all();

    //todo del request
    $explosives = explosive::create($request->all());

    //ver monto a aumentar      
    /*$mount_max=  request('amount');
    //ver id del articulo a umentar
    $id_article=request('id_article');


//consulta de 
    $amounttable = DB::table('articles')
    ->where('articles.id','=',$id_article);     
//incrementa el stock 
    $amounttable->increment('stock', $mount_max);

      */
    //redireccionar
/*return redirect()->route('livewire.explosives.edit', $explosives)->with('mensaje', 'explosive CREADA');
  }*/

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    //registros de 1 mas a detalle
    $explosive = explosive::find($id);
    return view('livewire.explosives.show')->with('explosive', $explosive);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(explosive $explosive)
  {  // $area=area::pluck('area','id'); 
    $articles = article::pluck('name', 'id');
    return view('livewire.explosives.edit', compact('explosive', 'articles'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, explosive $explosive)
  {
    $request->validate(
      [
        'id',
        'unidad',
        'vencity',
        'id_article'

      ]
    );

    //  return $articulo;
    $explosive->update($request->all());     //redireccionar  y mensaje

    toastr()->success('El explosivo se modificó correctamente!', 'Correcto');
    return redirect()->route('livewire.explosives.index', $explosive);//->with('mensaje', 'EL explosive SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(explosive $explosive)
  {
    $explosive->delete();
    toastr()->success('El explosivo se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.explosives.index', $explosive);//->with('mensaje', 'EL explosive SE ELIMINO');

  }


  public function explosive1()
  {
    $explosives = explosive::select('explosives.id', 'explosive', 'cant_max', 'stores.name', 'explosives.description')
      ->join('stores', 'explosives.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.explosives.explosive1', compact('explosives'));
    //  return view('livewire.explosives.explosive1');
  }
}