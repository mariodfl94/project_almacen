<?php

namespace App\Http\Livewire;

use App\Models\area;
use App\Models\brand;
use App\Models\fuel;
use App\Models\category;
//use App\Models\state;
use App\Models\article;
use Illuminate\Http\Request;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\fuelExport;
use App\Imports\UsersImport;
use Barryvdh\DomPDF\Facade\Pdf;

class Fuels extends Component
{
  public function index()
  {
    // $fuels = fuel::all();
    //  $expanse_cs=expanse_c::all();
    $fuels = fuel::select('fuels.id','articles.name','categories.categories','areas.area'
    ,'brands.brand','fuels.unidad','articles.cant_max','articles.stock','articles.status','articles.description')
      ->join('articles', 'fuels.id_article', '=', 'articles.id')
      ->join('brands', 'articles.id_brand', '=', 'brands.id')
      ->join('categories', 'articles.id_category', '=', 'categories.id')
      ->join('areas', 'articles.id_area', '=', 'areas.id')
      ->get();//dd($fuels);
    $article = article::pluck(
      'id',
      'name',
    );
    $brands = brand::pluck('brand', 'id');
    // $area=area::pluck('id','name');
    $categories = category::pluck('categories', 'id');
    $areas = area::pluck('area', 'id');//dd($areas);
    return view('livewire.fuels.fuels', compact('fuels', 'areas', 'article', 'brands', 'categories'));
  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new fuelExport, 'combustible.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf()
  {
    $fuels = fuel::select('fuels.id','articles.name','categories.categories','areas.area'
    ,'brands.brand','fuels.unidad','articles.cant_max','articles.stock','articles.status','articles.description')
      ->join('articles', 'fuels.id_article', '=', 'articles.id')
      ->join('brands', 'articles.id_brand', '=', 'brands.id')
      ->join('categories', 'articles.id_category', '=', 'categories.id')
      ->join('areas', 'articles.id_area', '=', 'areas.id')
      ->get();//dd($fuels);
    $pdf = Pdf::loadView('livewire.fuels.pdf', compact('fuels'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }


  public function create()
  {
    $fuels = fuel::all();
    //  $expanse_cs=expanse_c::all();
    // $areas = area::all();
    $article = article::pluck(
      'id',
      'name',
      'price',
      'stock',
      'id_area',
      'id_status',
      'id_brand',
      'id_category',
      'description',
    );
    $brands = brand::all();
    // $area=area::pluck('id','name');

    $categories = category::all();
    $areas = area::pluck('area', 'id');
    dd($brands);
    // return view('livewire.fuels.create', compact('fuels', 'areas', 'article', 'brands', 'categories'));
//return view('livewire.fuels.create', compact('fuels', 'articles'));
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
    $fuels = new fuel();
    $fuels->unidad = $request->unidad;
    $fuels->use = $request->use;
    $fuels->id_article = $article->id;

    $fuels->save();

    toastr()->success('El explosivo se insertó correctamente!', 'Correcto');
    //redireccionar
    return redirect()->route('livewire.fuels.index', $fuels);//->with('mensaje', 'fuel CREADA');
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
    $fuel = fuel::find($id);
    return view('livewire.fuels.show')->with('fuel', $fuel);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(fuel $fuel)
  {  /* $area=area::pluck('area','id'); 
    $article=article::pluck('name','id');
 */
    return view('livewire.fuels.edit', compact('fuel'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, fuel $fuels)
  {

    $article = new article();
    $article->name = $request->name;
    $article->price = $request->price;
    $article->stock = $request->stock;
    $article->cant_max = $request->cant_max;
    $article->id_area = $request->id_area;
    $article->status = $request->status;
    $article->id_brand = $request->id_brand;
    $article->id_category = $request->id_category;
    $article->description = $request->description;
    $article->save();

    $idAreaRecienGuardada = $article->id;
    //  echo($idAreaRecienGuardada);
    $fuels = new fuel();
    $fuels->unidad = $request->unidad;
    $fuels->use = $request->use;
    //$fuels->material = $request->material;
    $fuels->id_article = $article->id;

    $fuels->save();
    //  return $articulo;
    //   $fuel->update($request->all());     //redireccionar  y mensaje

    toastr()->success('El explosivo se modificó correctamente!', 'Correcto');
    return redirect()->route('livewire.fuels.index', $fuels);//->with('mensaje', 'EL fuel SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(fuel $fuel)
  {
    $fuel->delete();

    toastr()->success('El combustible se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.fuels.index', $fuel);//->with('mensaje', 'EL fuel SE ELIMINO');

  }


  public function fuel1()
  {
    $fuels = fuel::select('fuels.id', 'fuel', 'cant_max', 'stores.name', 'fuels.description')
      ->join('stores', 'fuels.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.fuels.fuel1', compact('fuels'));
    //  return view('livewire.fuels.fuel1');
  }
}
