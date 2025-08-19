<?php

namespace App\Http\Livewire;

use App\Models\area;
use App\Models\article;
use App\Models\brand;
use App\Models\category;
//use App\Models\state;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Models\tool;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\toolExport;
use App\Imports\UsersImport;

class Tools extends Component
{
  public function index()
  {

    $article = article::pluck(
      'id',
      'name',
      'price',
      'stock',
      'id_area',
      'status',
      'id_brand',
      'id_category',
      'description',
    );
    $brand = brand::pluck('brand','id');
    // $area=area::pluck('','id''id','name');
    /*$brand = brand::join('articles', 'brands.id', '=', 'articles.id_brand')->
    join('tools', 'brands.id', '=', 'articles.id_brand')
    -> where( 'tools.id_article', '!=', 'articles.id_brand')->get()

->pluck('brand','brands.id');*/

    $category = category::pluck('categories','id');
    $area = area::where('id_almacen',3)->pluck('area','id');
    $tools = tool::select('*')
      ->join('articles', 'tools.id_article', '=', 'articles.id')
                   
      ->get();

    return view('livewire.tools.tools', compact('area', 'tools', 'article', 'brand', 'category'));
    //  return view('livewire.areas.area1');
  }

  public function create()
  {
    $tools = new tool();
    $area = area::pluck('area', 'id');
    $category = category::pluck('categories', 'id');
    $brand = brand::pluck('brand', 'id');

   // $state = state::pluck('state', 'id');
    return view('livewire.tools.create', compact('tools', 'area', 'category', 'brand'));
  }


  public function pdf()
  {

    $article = article::pluck(
      'id',
      'name',
      'price',
      'stock',
      'id_area',
      'status',
      'id_brand',
      'id_category',
      'description',
    );
    $brand = brand::pluck('brand','id');
    // $area=area::pluck('','id''id','name');
  
    $category = category::pluck('categories','id');
    $area = area::pluck('area','id');
    $tools = tool::select('*')
      ->join('articles', 'tools.id_article', '=', 'articles.id')
      //      ->where('name','=','mineria')              
      ->get();
    $pdf = Pdf::loadView('livewire.tools.pdf', compact('tools', 'area', 'category', 'brand'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new toolExport, 'herramientas.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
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
    $article->status = $request->status;
    $article->id_brand = $request->id_brand;
    $article->id_category = $request->id_category;
    $article->description = $request->description;
    $article->save();

    $idAreaRecienGuardada = $article->id;
    //  echo($idAreaRecienGuardada);
    $tools = new Tool();
    $tools->medida = $request->medida;
    $tools->codigo = $request->codigo;
    $tools->material = $request->material;
    $tools->id_article = $article->id;

    $tools->save();
    //retorna vista depeticion
    // return $idAreaRecienGuardada;

    //todo del request
    // $tools=tool::create($request->all());   
    //redireccionar
    toastr()->success('La herramienta se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.tools.index', $tools);//->with('mensaje', 'tool CREADA');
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
    /*   $tools = tool::find($id);
       $article=article::pluck('name','price','stock','cant_max');
       $area=area::pluck('area','id');
       $category=category::pluck('categories','id');
       $brand=brand::pluck('brand','id');
       $state=state::pluck('state','id');*/
    // 

    $tool = tool::select(
      'articles.id',
      'articles.name',
      'articles.price',
      'articles.price',
      'articles.stock',
      'articles.cant_max',
      'tools.medida',
      'tools.codigo',
      'tools.material',
      'brands.brand',
      'areas.area',
      'categories.categories'
    )
      ->join('articles', 'tools.id_article', '=', 'articles.id')
      ->join('brands', 'articles.id_brand', '=', 'brands.id')
      ->join('areas', 'articles.id_area', '=', 'areas.id')
      ->join('categories', 'articles.id_category', '=', 'categories.id')
      ->where('tools.id', '=', $id)
      ->first();


    //  return view('livewire.tools.tool1');

    // return $tool;
    return view('livewire.tools.show', compact('tool'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(tool $tool)
  {
    $tools = new tool();
    $area = area::pluck('area', 'id');
    $category = category::pluck('categories', 'id');
    $brand = brand::pluck('brand', 'id');

    //$state = state::pluck('state', 'id');
    return view('livewire.tools.edit', compact('tool', 'area', 'category', 'brand', 'state'));


  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, tool $tool)
  {//dd($request->id);
    $article =  article::findOrFail($request->id);dd($article);
    $article->name = $request->name;
    $article->price = $request->price;
    $article->stock = $request->stock;
    $article->cant_max = 100000;
    $article->id_area = $request->id_area;
    $article->status = $request->status;
    $article->id_brand = $request->id_brand;
    $article->id_category = $request->id_category;
    $article->description = $request->description;
    $article->save();

    $idAreaRecienGuardada = $article->id;
      
    $tools =  tool::findOrFail($request->id);
    $tools->medida = $request->medida;
    $tools->codigo = $request->codigo;
    $tools->material = $request->material;
    $tools->id_article = $article->id;

    $tools->save();
    $article->save();
   dd($tools);
    //  $idAreaRecienGuardada = $article->id;
    //  echo($idAreaRecienGuardada);
  
    return back();
   //redireccionar  y mensaj
  // $article->update($request->all()); 
       // $tool->update($request->all());     //redireccionar  y mensaje
        toastr()->success('Se modificó correctamente!', 'Correcto');
       
       // return redirect()->route('livewire.tools.index');//->with('mensaje', 'EL brand SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(tool $tool)
  {
    $tool->delete();
    toastr()->success('La herramienta se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.tools.index', $tool)->with('mensaje', 'EL tool SE ELIMINO');

  }


  public function tool1()
  {
    $tools = tool::select('tools.id', 'tool', 'cant_max', 'stores.name', 'tools.description')
      ->join('stores', 'tools.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.tools.tool1', compact('tools'));
    //  return view('livewire.tools.tool1');
  }
}

