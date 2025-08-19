<?php

namespace App\Http\Livewire;

use App\Models\article;
use App\Models\deliveryart;
use App\Models\entranceart;
use App\Models\User;
use App\Models\tool;
use App\Models\fuel;
use App\Models\explosive;
use App\Models\product;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\deliveryartExport;
use App\Exports\dfuelExport;
use App\Exports\dtoolExport;
use App\Exports\dexplosivesExport;
use App\Exports\dproductExport;
use App\Imports\UsersImport;
//use Carbon\Carbon;
class Deliveryarts extends Component
{/*
  $numeros = Table::all()->pluck('num')->toArray(); //Esto te va a devolver únicamente num en forma de arreglo
  $rango_total = range(1, max($numeros)); //Esto crea el rango esperado de valores desde 1 hasta el valor máximo encontrado en $numeros
  $valores_faltantes= array_diff($rango_total, $numeros);*/
  public function toold()
  {
    $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'tools.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      ->get();//echo($tools);
    //dd($tools);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    //  return view('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
    return view('livewire.deliveryarts.deliveryarts', compact('tools', 'user', 'article'));
    //  return view('livewire.tools.tool1');
  }

  public function pdftools(Request $request)
  {$startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
     $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
    ->join('users', 'deliveryarts.id_user', '=', 'users.id')
    ->whereBetween('deliveryarts.date_ent', [$startDate, $endDate])->get();

    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.deliveryarts.pdf', compact('tools', 'user', 'article'));
    return $pdf->stream();
  }
  public function exportar()
  {
    return Excel::download(new deliveryartExport, 'entregas_herramientas.xlsx');
  }
  public function productd()
  {
    $products = product::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'products.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      //    ->where('tools.codigo', '=', 'mineria')
      ->get();
    //dd($tools);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    //  return view('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
    return view('livewire.deliveryarts.productd', compact('products', 'user', 'article'));
    //  return view('livewire.tools.tool1');
  }

  public function pdfproductd(Request $request)
  {

    $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
     $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
    ->join('users', 'deliveryarts.id_user', '=', 'users.id')
    ->whereBetween('deliveryarts.date_ent', [$startDate, $endDate])->get();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.deliveryarts.pdfproductd', compact('products', 'user', 'article'));
    return $pdf->stream();
  }
  public function exportarproductd()
  {
    return Excel::download(new dproductExport, 'entregas_producto.xlsx');
  }

  public function exportarexplosivesd()
  {
    return Excel::download(new dexplosivesExport, 'entregas_explosivos.xlsx');
  }

  public function exportarfueld()
  {
    return Excel::download(new dfuelExport, 'entregas_combustible.xlsx');
  }
  public function exportartoold()
  {
    return Excel::download(new dtoolExport, 'entregas_herramienta.xlsx');
  }
  public function fuelsd()
  {
    $deliveryarts = fuel::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'fuels.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      //    ->where('tools.codigo', '=', 'mineria')
      ->get();
    //dd($deliveryarts);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    //  return viºew('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
    return view('livewire.deliveryarts.fuelsd', compact('deliveryarts', 'user', 'article'));
    //  return view('livewire.tools.tool1');
  }
  public function pdffuels(Request $request)
  {
    $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
     $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
    ->join('users', 'deliveryarts.id_user', '=', 'users.id')
    ->whereBetween('deliveryarts.date_ent', [$startDate, $endDate])->get();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.deliveryarts.pdffuelsd', compact('deliveryarts', 'user', 'article'));
    return $pdf->stream();
  }

  public function explosivesd()
  {
    $deliveryarts = explosive::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'explosives.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      //    ->where('tools.codigo', '=', 'mineria')
      ->get();
    //dd($tools);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    //  return view('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
//dd($user);
    return view('livewire.deliveryarts.explosivesd', compact('deliveryarts', 'user', 'article'));
    //  return view('livewire.tools.tool1');
  }

  public function pdfexplosivesd(Request $request)
  {
    $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
     $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
    ->join('users', 'deliveryarts.id_user', '=', 'users.id')
    ->whereBetween('deliveryarts.date_ent', [$startDate, $endDate])->get();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.deliveryarts.pdfexplosivesd', compact('deliveryarts', 'user', 'article'));
    return $pdf->stream();
  }

  //herramientas index856   .0bn 
  public function index()
  {
    $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'tools.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      ->get();//echo($deliveryarts);
    // $deliveryarts = deliveryart::all();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliveryarts.deliveryarts', compact('tools', 'user', 'article'));
  }




  public function create()
  {
    $deliveryarts = new deliveryart();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliveryarts.create', compact('deliveryarts', 'user', 'article'));
  }
  public function createp()
  {
    $deliveryarts = new deliveryart();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliveryarts.createp', compact('deliveryarts', 'user', 'article'));
  }
  public function createe()
  {
    $deliveryarts = new deliveryart();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliveryarts.createe', compact('deliveryarts', 'user', 'article'));
  }
  public function createf()
  {
    $deliveryarts = new deliveryart();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliveryarts.createf', compact('deliveryarts', 'user', 'article'));
  }

  protected $casts = [
    'date_ent' => 'datetime'
];
protected $dates = ['date_ent'];

  public function pdfdeliveryarts(Request $request)
  {$startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
     $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
    ->join('users', 'deliveryarts.id_user', '=', 'users.id')
    ->whereBetween('deliveryarts.date_ent', [$startDate, $endDate])
    
    ->get();//echo($deliveryarts);
  // $deliveryarts = deliveryart::all();
 //   $deliveryarts = deliveryart::all(); 
    
  //  $i=strtotime( $startDate);$f=strtotime( $endDate);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.deliveryarts.pdf', compact('tools', 'user', 'article'));
    return $pdf->stream();
    //$i= Carbon::parse($request->date_in)->format('m-d-Y');
   // $f= Carbon::parse($request->date_fin)->format('m-d-Y');
    // consulta sql
  //$deliveryarts=deliveryart::whereBetween('date_ent', [$i->startOfDay(), $f->endOfDay()])->get();
 //echo ($startDate.$endDate);
    //$ingresos = deliveryart::orderBy('date_ent', 'desc')->whereBetween('date_ent', [$fi, $ff])->get();
   // $total = $ingresos->sum('monto');
   /*$deliveryarts = deliveryart::whereBetween('date_ent', [$startDate, $endDate])
            ->get();-**/

    //return view('ingresos.reportes.reporte-fecha', compact('ingresos', 'total'));



  
    //return $pdf->download('invoice.pdf');
  }
  
  /*public function reportResult(Request $request){        
    $fi = $request->fecha_ini.' 00:00:00';
    $ff = $request->fecha_fin.' 23:59:59';

    $ingresos = Ingresos::orderBy('date', 'desc')->whereBetween('date', [$fi, $ff])->get();
    $total = $ingresos->sum('monto');
    
    return view('ingresos.reportes.reporte-fecha', compact('ingresos', 'total'));
}*/

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $request->validate(
      [
        'date_ent' => 'required',
        'time' => 'required',
        'id_user' => 'required',
        'id_article' => 'required',
        'amount' => 'required',
        'date_dev',
        'description',
      ]
    );
    //retorna vista depeticion
    //  return $request->all();
    //todo del request
    //ver monto a disminuir      
    $mount_max = (int) request('amount');
    //ver id del articulo a umentar
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();

    $obj = $amounttable->cant_max;
    $idd = (int) $obj;
    $stock = $amounttable->stock;
    //   $kk=$amounttable-$mount_max;
    $ss = $stock - $mount_max;
    //  return $ss;
    // comparar y editar
    //resta el stock 
    //    $obj->decrement($stock, $mount_max);
    if ($ss < 0) {
      toastr()->error('La cantidad del artículo es insuficiente', 'Falló');
      return redirect()->route('livewire.deliveryarts.index');//->with('mensaje', 'no hay stock'); 
    } else {
      $amounttable->decrement('stock', $mount_max);
      $deliveryarts = deliveryart::create($request->all());
      toastr()->success('la transaccion se insertó correctamente!', 'Correcto');
      return redirect()->route('livewire.deliveryarts.index', $deliveryarts);//->with('mensaje', 'deliveryart CREADA');
    }
  }


  public function storep(Request $request)
  {
    $request->validate(
      [
        'date_ent' => 'required',
        'time' => 'required',
        'id_user' => 'required',
        'id_article' => 'required',
        'amount' => 'required',
        'date_dev',
        'description',
      ]
    );
    $mount_max = (int) request('amount');
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();
    $obj = $amounttable->cant_max;
    $idd = (int) $obj;
    $stock = $amounttable->stock;
    //   $kk=$amounttable-$mount_max;
    $ss = $stock - $mount_max;
    //  return $ss;
    // comparar y editar
    //resta el stock 
    //    $obj->decrement($stock, $mount_max);
    if ($ss < 0) {
      toastr()->error('La cantidad del artículo es insuficiente', 'Falló');
      return redirect()->route('livewire.deliveryarts.productd')->with('mensaje', 'no hay stock');
    } else {
      $deliveryarts = deliveryart::create($request->all());
      $amounttable->decrement('stock', $mount_max);
      toastr()->success('la transaccion se insertó correctamente!', 'Correcto');
      return redirect()->route('livewire.deliveryarts.productd', $deliveryarts)->with('mensaje', 'deliveryart CREADA');
    }
  }

  public function storef(Request $request)
  {
    $request->validate(
      [
        'date_ent' => 'required',
        'time' => 'required',
        'id_user' => 'required',
        'id_article' => 'required',
        'amount' => 'required',
        'date_dev',
        'description',
      ]
    );
    //retorna vista depeticion
    //  return $request->all();
    //todo del request
    //ver monto a disminuir      
    $mount_max = (int) request('amount');
    //ver id del articulo a umentar
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();

    $obj = $amounttable->cant_max;
    $idd = (int) $obj;
    $stock = $amounttable->stock;
    //   $kk=$amounttable-$mount_max;
    $ss = $stock - $mount_max;
    //  return $ss;
    // comparar y editar
    //resta el stock 
    //    $obj->decrement($stock, $mount_max);
    if ($ss < 0) {
      toastr()->error('La cantidad del artículo es insuficiente', 'Falló');
      return redirect()->route('livewire.deliveryarts.createf')->with('mensaje', 'no hay stock');
    } else {
      $deliveryarts = deliveryart::create($request->all());
      toastr()->success('la transaccion se insertó correctamente!', 'Correcto');
      $amounttable->decrement('stock', $mount_max);
      return redirect()->route('livewire.deliveryarts.fuelsd', $deliveryarts)->with('mensaje', 'deliveryart CREADA');
    }
  }

  public function storee(Request $request)
  {
    $request->validate(
      [
        'date_ent' => 'required',
        'time' => 'required',
        'id_user' => 'required',
        'id_article' => 'required',
        'amount' => 'required',
        'date_dev',
        'description',
      ]
    );
      
    $mount_max = (int) request('amount');
    //ver id del articulo a umentar
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();

    $obj = $amounttable->cant_max;
    $idd = (int) $obj;
    $stock = $amounttable->stock;
    //   $kk=$amounttable-$mount_max;
    $ss = $stock - $mount_max;
    //  return $ss;
    // comparar y editar
    //resta el stock 
    //    $obj->decrement($stock, $mount_max);
    if ($ss < 0) {
      toastr()->error('La cantidad del artículo es insuficiente', 'Falló');
      return redirect()->route('livewire.deliveryarts.createe')->with('mensaje', 'no hay stock');
    } else {
      $deliveryarts = deliveryart::create($request->all());
      toastr()->success('la transaccion se insertó correctamente!', 'Correcto');
      $amounttable->decrement('stock', $mount_max);
      return redirect()->route('livewire.deliveryarts.explosivesd', $deliveryarts)->with('mensaje', 'deliveryart CREADA');
    }
  }
  //redireccionar

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    //registros de 1 mas a detalle
    $deliveryart = deliveryart::find($id);
    return view('livewire.deliveryarts.show')->with('deliveryart', $deliveryart);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(deliveryart $deliveryart)
  {
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliveryarts.edit', compact('deliveryart', 'user', 'article'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, deliveryart $deliveryart)
  {
    $request->validate(
      [
        'date_ent' => 'required',
        'time' => 'required',
        'id_user' => 'required',
        'id_article' => 'required',
        'amount' => 'required',
        'date_dev',
        'description',
      ]
    );

    //  return $articulo;
    $deliveryart->update($request->all());     //redireccionar  y mensaje
    toastr()->success('la transaccion se modificó correctamente!', 'Correcto');
    return back();//redirect()->route('livewire.deliveryarts.index', $deliveryart);//->with('mensaje', 'EL deliveryart SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(deliveryart $deliveryart)
  {
    $deliveryart->delete();
    toastr()->success('la transaccion se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.deliveryarts.index', $deliveryart);//->with('mensaje', 'EL deliveryart SE ELIMINO');

  }

  public function dev()
  {
    $deliveryarts = deliveryart::select('*')
      ->where('date_dev', '!=', 'NULL')
      ->get();
    return view('livewire.deliveryarts.dev', compact('deliveryarts'));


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
  public function deliveryart1()
  {
    $deliveryarts = deliveryart::select('deliveryarts.id', 'deliveryart', 'cant_max', 'stores.name', 'deliveryarts.description')
      ->join('stores', 'deliveryarts.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.deliveryarts.deliveryart1', compact('deliveryarts'));
    //  return view('livewire.deliveryarts.deliveryart1');
  }


  //TODO DEMANDA
  public function demanda()
  {

    $demandas = deliveryart::select(
      'articles.id',
      'articles.name',
      DB::raw('SUM(stock) as stock'),
      'deliveryarts.date_ent'
    )
      ->join('articles', 'deliveryarts.id_article', '=', 'articles.id')
      //  ->where('receiver_id',$id)
      ->orderBy('date_ent', 'desc')
      ->groupBy('deliveryarts.date_ent')
      //  ->sum('date_ent')
      ->get();
    //  return $demandas;              // ->unique('sender_id')
    return view('livewire.deliveryarts.demanda', compact('demandas'));

  }
  //SELECT 'article.id', SUM(articles.stock) as cuan FROM `entrancearts` INNER JOIN articles on 'deliveryarts.id_article' = 'articles.id';
  public function pdfdemanda()
  {
    //return view('livewire.areas.pdf');
    $deliveryarts = deliveryart::select('articles.name', 'deliveryarts.amount', 'deliveryarts.date_ent')
      ->join('articles', 'deliveryarts.id_article', '=', 'articles.id')
      ->groupBy('deliveryarts.date_ent');
    $pdf = Pdf::loadView('livewire.deliveryarts.pdfdemanda', compact('deliveryarts'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }






  public function storedev(Request $request)
  {
    dd($request);
  }
}
