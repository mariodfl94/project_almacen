<?php

namespace App\Http\Livewire;

use App\Models\area;
use App\Models\article;
use App\Models\brand;
use App\Models\category;
use App\Models\product;
//use App\Models\state;
use Illuminate\Http\Request;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Hamcrest\Core\HasToString;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\productExport;
use App\Imports\UsersImport;

class Products extends Component
{

  public function index()
  {$area = area::pluck('area', 'id');
    $products = product::all();
    $article = article::pluck(
      'id',
      'name',
      'price',
      'stock',
      'id_area',
      'cant_max',
      'id_status',
      'id_brand',
      'id_category',
      'description',
    );
    $brand = brand::pluck('brand','id');
    // $area=area::pluck('id','name');
   // $states = state::all();
    $category = category::pluck('categories','id');

    $products = product::select('*')
      ->join('articles', 'products.id_article', '=', 'articles.id')
      //      ->where('name','=','mineria')              
      ->get();

    return view('livewire.products.products', compact('products','area', 'article', 'brand', 'category'));
    //  return view('livewire.areas.area1');

  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new productExport, 'producto.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function create()
  {
    $products = new product();
    $area = area::pluck('area', 'id');
    $category = category::pluck('categories', 'id');
    $brand = brand::pluck('brand', 'id');
  //  $state = state::pluck('state', 'id');
    return view('livewire.products.create', compact('products', 'area', 'category', 'brand'));
  }


  public function pdf()
  {
    $area = area::pluck('area', 'id');
    $products = product::all();
    $article = article::pluck(
      'id',
      'name',
      'price',
      'stock',
      'id_area',
      'cant_max',
      'id_status',
      'id_brand',
      'id_category',
      'description',
    );
    $brand = brand::pluck('brand','id');
    // $area=area::pluck('id','name');
   // $states = state::all();
    $category = category::pluck('categories','id');

    $products = product::select('*')
      ->join('articles', 'products.id_article', '=', 'articles.id')
      //      ->where('name','=','mineria')              
      ->get();

    $pdf = Pdf::loadView('livewire.products.pdf', compact('products','area', 'article', 'brand', 'category'));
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
    $article = new article();
    $article->name = $request->name;
    $article->price = $request->price;
    $article->stock = $request->stock;
    $article->cant_max = 10000;
    $article->id_area = $request->id_area;
    $article->status = $request->status;
    $article->id_brand = $request->id_brand;
    $article->id_category = $request->id_category;
    $article->description = $request->description;
    $article->save();

    $idAreaRecienGuardada = $article->id;
    //  echo($idAreaRecienGuardada);
    $products = new product();
    $products->elaboration = $request->elaboration;
    $products->vencity = $request->vencity;
    //$products->extend = $request->extend;
    $products->group = $request->group;
    $products->id_article = $article->id;

    $products->save();
    //retorna vista depeticion
    // return $idAreaRecienGuardada;

    //todo del request
    // $products=product::create($request->all());   
    //redireccionar

    toastr()->success('El producto se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.products.index', $products);//->with('mensaje', 'product CREADA');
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
    $product = product::find($id);
    return view('livewire.products.show')->with('product', $product);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(product $product)
  {
    return view('livewire.products.edit', compact('product'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request)
  {
    $article = article::findOrFail($request->id);
    //$article = new article();
    $article->name = $request->name;
    $article->price = $request->price;
    $article->stock = $request->stock;
    $article->id_area = $request->id_area;
    $article->id_status = $request->id_status;
    $article->id_brand = $request->id_brand;
    $article->id_category = $request->id_category;
    $article->description = $request->description;
    $article->save();

    //  $idAreaRecienGuardada = $article->id;
    //  echo($idAreaRecienGuardada);
    $product = product::findOrFail($request->id_article);
    $product->medida = $request->medida;
    $product->codigo = $request->codigo;
    $product->material = $request->material;
    $product->id_article = $article->id;
    $product->save();

    $product->update($request->all());     //redireccionar  y mensaje

    toastr()->success('El producto se modificó correctamente!', 'Correcto');
    return redirect()->route('livewire.products.index', $product);//->with('mensaje', 'EL product SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(product $product)
  {
    $product->delete();

    toastr()->success('El producto se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.products.index', $product);//->with('mensaje', 'EL product SE ELIMINO');

  }


  public function product1()
  {
    $products = product::select('products.id', 'product', 'cant_max', 'stores.name', 'products.description')
      ->join('stores', 'products.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.products.product1', compact('products'));
    //  return view('livewire.products.product1');
  }


  //VENCIMIENTO OTRO BLADE
  public function expire()
  {
    $expires = product::select('products.id', 'articles.name', 'articles.stock', 'products.vencity')
      ->join('articles', 'products.id_article', '=', 'articles.id')
      ->get();
    //dd($expire);
    return view('livewire.products.expire', compact('expires'));
  }

  public function expirepdf()
  {
    $expires = product::select('products.id', 'articles.name', 'articles.stock', 'products.vencity')
      ->join('articles', 'products.id_article', '=', 'articles.id')
      ->get();
    $pdf = Pdf::loadView('livewire.products.expirepdf', compact('expires'));
    return $pdf->stream();

    //dd($expire);
  }
  /*  $now = Carbon::now()->format('Y-m-d');
    $fechaAntigua  = product::first()->vencity;
    $venciof = Carbon::parse($fechaAntigua)->format('Y-m-d');
  $cantidadDias = $fechaAntigua->diffInDays($now);
  //si el resultado es menor a 5
if($cantidadDias <= 5){
// echo '¿caca';
$venc='venciendose :';
}
//si el resultado es mayo a 5
else{  
// dd es para mostrar el resultado dd ($cantidadDias);
$venc='en orden';
}
dd ($venc);

   */
}


