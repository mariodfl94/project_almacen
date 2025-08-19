<?php

namespace App\Http\Livewire;

use App\Models\entranceart;
use App\Models\User;
use Livewire\Component;
use App\Models\area;
use App\Models\product;
use App\Models\article;
use App\Models\fuel;
use App\Models\explosive;
use App\Models\category;
use App\Models\tool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\eproductExport;
use App\Exports\dexplosivesExport;
use App\Exports\eexplosiveExport;
use App\Exports\efuelExport;
use App\Exports\etoolExport;

class Entrancearts extends Component
{

  public function index()
  {
    // $entrancearts = entranceart::all();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    $entrancearts = tool::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
      ->join('articles', 'tools.id_article', '=', 'articles.id')
      ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
      ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
      // ->where('name', '=', 'mineria')
      ->get();//dd($entrancearts);  echo($entrancearts)
    //echo($entrancearts);
    return view('livewire.entrancearts.entrancearts', compact('entrancearts', 'area', 'article'));
  }
  public function indexe()
  {
    $entrancearts = explosive::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
      ->join('articles', 'explosives.id_article', '=', 'articles.id')
      ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
      ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
      // ->where('name', '=', 'mineria')
      ->get();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.entrancearts.explosivese', compact('entrancearts', 'area', 'article'));
  }
  public function indexf()
  {
    $entrancearts = fuel::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
      ->join('articles', 'fuels.id_article', '=', 'articles.id')
      ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
      ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
      // ->where('name', '=', 'mineria')
      ->get();
    $fuels = fuel::all();
    //  $expanse_cs=expanse_c::all();
    $article = article::pluck(
      'name',
      'id'
    );
    $area = area::pluck(
      'area',
      'id'
    );
    //return view('livewire.fuels.fuels', compact('fuels', 'areas', 'article', 'brands', 'states', 'categories'));
    return view('livewire.entrancearts.fuelse', compact('entrancearts', 'fuels', 'area', 'article'));
  }
  public function indexp()
  {
    $entrancearts = product::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
      ->join('articles', 'products.id_article', '=', 'articles.id')
      ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
      ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
      // ->where('name', '=', 'mineria')
      ->get();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.entrancearts.producte', compact('entrancearts', 'area', 'article'));
  }


  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new entranceart, 'entradas_de_herramientas.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf(Request $request)
  {
    $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';

    $entrancearts = tool::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
      ->join('articles', 'tools.id_article', '=', 'articles.id')
      ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
      ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
      ->whereBetween('entrancearts.date', [$startDate, $endDate])
      ->get();
   // dd($entrancearts);
    $pdf = Pdf::loadView('livewire.entrancearts.pdf', compact('entrancearts'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }


  public function create()
  {
    $entrancearts = new entranceart();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.entrancearts.create', compact('entrancearts', 'area', 'article'));
  }

  public function store(Request $request)
  {
    $request->validate(
      [
        'date' => 'required',
        'time' => 'required',
        'amount' => 'required',
        'id_area' => 'required',
        'id_article' => 'required',
        'description' => 'required',
      ]
    );
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();
    //   $amount=(int)$request->amount;
    $mount = (int) request('amount');
    $cant_max = (int) $amounttable->cant_max;
    $stock = $amounttable->stock;
    $stock = (int) $stock;
    $stockt = $mount + $stock;
    //incrementa el stock 
    if ($stockt > $cant_max) {
      toastr()->error('Cantidad insuficiente!', 'Falló');
      return redirect()->route('livewire.entrancearts.index');//->with('mensaje', 'no hay stock');
    } else {
      $amounttable->increment('stock', $mount);
      $entrancearts = entranceart::create($request->all());
toastr()->success('la transaccion se realizó correctamente!', 'Correcto');
      return redirect()->route('livewire.entrancearts.index', $request);//->with('mensaje', 'deliveryart CREADA');
    }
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
    $entranceart = entranceart::find($id);
    return view('livewire.entrancearts.show')->with('entranceart', $entranceart);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(entranceart $entranceart)
  {
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.entrancearts.edit', compact('entranceart', 'area', 'article'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, entranceart $entranceart)
  {
    $request->validate(
      [
        'date' => 'required',
        'time' => 'required',
        'amount' => 'required',
        'id_area' => 'required',
        'id_article' => 'required',
        'description' => 'required',
      ]
    );

    //  return $articulo;
    $entranceart->update($request->all());     //redireccionar  y mensaje
    toastr()->success('la transaccion se modificó correctamente!', 'Correcto');
    return redirect()->route('livewire.entrancearts.index', $entranceart);//->with('mensaje', 'EL entranceart SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(entranceart $entranceart)
  {
    $entranceart->delete();
    toastr()->success('la transaccion se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.entrancearts.index', $entranceart);//->with('mensaje', 'EL entranceart SE ELIMINO');

  }




  public function entranceart1()
  {
    $entrancearts = entranceart::select('entrancearts.id', 'entranceart', 'cant_max', 'stores.name', 'entrancearts.description')
      ->join('stores', 'entrancearts.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.entrancearts.entranceart1', compact('entrancearts'));
    //  return view('livewire.entrancearts.entranceart1');
  }











  public function toold()
  {
    $tools = tool::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'tools.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      //    ->where('tools.codigo', '=', 'mineria')
      ->get();
    //dd($tools);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    //  return view('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
    return view('livewire.deliveryarts.deliveryarts', compact('tools', 'user', 'article'));
    //  return view('livewire.tools.tool1');
  }

  public function pdftoole(Request $request)
  {  $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
    $entrancearts = tool::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
    ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
    ->whereBetween('entrancearts.date', [$startDate, $endDate])
    ->get();
    /*  $area = area::pluck('area', 'id');
      $article = article::pluck('name', 'id');*/
    $pdf = Pdf::loadView('livewire.entrancearts.pdf', compact('entrancearts'));//, 'area', 'article'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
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

  public function pdfproducte(Request $request)
  {
    //return view('livewire.areas.pdf');
    $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
    $entrancearts = tool::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
    ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
    ->whereBetween('entrancearts.date', [$startDate, $endDate])
    ->get();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');//dd($entrancearts);
    $pdf = Pdf::loadView('livewire.entrancearts.pdfproductse', compact('entrancearts', 'area', 'article'));
    return $pdf->stream();
  }
  public function exportarproductd()
  {
    return Excel::download(new eproductExport, 'entregas_producto.xlsx');
  }

  public function exportarexplosivesd()
  {
    return Excel::download(new eexplosiveExport, 'entregas_explosivos.xlsx');
  }
  public function importexplosivesd()
  {
    return Excel::download(new eexplosiveExport, 'entregas_explosivos.xlsx');
  }
  public function exportarfueld()
  {
    return Excel::download(new efuelExport, 'entregas_combustible.xlsx');
  }
  public function exportartoold()
  {
    return Excel::download(new etoolExport, 'entregas_herramienta.xlsx');
  }
  public function fuelse()
  {
    $fuels = fuel::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'fuels.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      //    ->where('tools.codigo', '=', 'mineria')
      ->get();
    //dd($tools);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    //  return viºew('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
    return view('livewire.deliveryarts.fuelsd', compact('fuels', 'user', 'article'));
    //  return view('livewire.tools.tool1');
  }
  public function pdffuels(Request $request)
  {
    $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
    $entrancearts = tool::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
    ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
    ->whereBetween('entrancearts.date', [$startDate, $endDate])
    ->get();
    //$entrancearts = entranceart::all();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.entrancearts.pdffuelse', compact('entrancearts', 'area', 'article'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }

  public function explosivesd()
  {
    $explosives = explosive::select('deliveryarts.id', 'users.name', 'deliveryarts.time', 'deliveryarts.date_dev', 'deliveryarts.date_ent', 'deliveryarts.amount', 'articles.name as names', 'deliveryarts.description')
      ->join('articles', 'explosives.id_article', '=', 'articles.id')
      ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
      ->join('users', 'deliveryarts.id_user', '=', 'users.id')
      //    ->where('tools.codigo', '=', 'mineria')
      ->get();
    //dd($tools);
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    //  return view('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
    return view('livewire.deliveryarts.explosivesd', compact('explosives', 'user', 'article'));
    //  return view('livewire.tools.tool1');
  }

  public function pdfexplosives(Request $request)
  {  //return view('livewire.areas.pdf');
    $startDate = $request->date_in;
    $endDate = $request->date_fin;//.' 23:59:59';
    $entrancearts = tool::select('entrancearts.id', 'entrancearts.date', 'entrancearts.time', 'entrancearts.amount', 'areas.area', 'articles.name', 'entrancearts.description')
    ->join('articles', 'tools.id_article', '=', 'articles.id')
    ->join('entrancearts', 'articles.id', '=', 'entrancearts.id_article')
    ->join('areas', 'entrancearts.id_area', '=', 'areas.id')
    ->whereBetween('entrancearts.date', [$startDate, $endDate])
    ->get();
    //$entrancearts = entranceart::all();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.entrancearts.pdfexplosivese', compact('entrancearts', 'area', 'article'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }



  public function createp()
  {
    $entrancearts = new entranceart();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.entrancearts.createp', compact('entrancearts', 'area', 'article'));
  }
  public function createe()
  {
    $entrancearts = new entranceart();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.entrancearts.createe', compact('entrancearts', 'area', 'article'));
  }
  public function createf()
  {
    $entrancearts = new entranceart();
    $area = area::pluck('area', 'id');
    $article = article::pluck('name', 'id');
    //dd($entrancearts);
    return view('livewire.entrancearts.createf', compact('entrancearts', 'area', 'article'));
  }



  public function storet(Request $request)
  {
    $request->validate(
      [
        'date' => 'required',
        'time' => 'required',
        'amount' => 'required',
        'id_area' => 'required',
        'id_article' => 'required',
        'description' => 'required',
      ]
    );
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();
    //   $amount=(int)$request->amount;
    $mount = (int) request('amount');
    $cant_max = (int) $amounttable->cant_max;
    $stock = $amounttable->stock;
    $stock = (int) $stock;
    $stockt = $mount + $stock;
    //incrementa el stock 
    if ($stockt > $cant_max) {
       toastr()->error('Cantidad insuficiente!', 'Falló');
      return redirect()->route('livewire.entrancearts.indext');//->with('mensaje', 'no hay stock');
    } else {
      $amounttable->increment('stock', $mount);
      $entrancearts = entranceart::create($request->all());
toastr()->success('la transaccion se realizó correctamente!', 'Correcto');
      return redirect()->route('livewire.entrancearts.indext', $request);//->with('mensaje', 'deliveryart CREADA');
    }
  }


  public function storep(Request $request)
  {
    $request->validate(
      [
        'date' => 'required',
        'time' => 'required',
        'amount' => 'required',
        'id_area' => 'required',
        'id_article' => 'required',
        'description' => 'required',
      ]
    );
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();
    //   $amount=(int)$request->amount;
    $mount = (int) request('amount');
    $cant_max = (int) $amounttable->cant_max;
    $stock = $amounttable->stock;
    $stock = (int) $stock;
    $stockt = $mount + $stock;
    //incrementa el stock 
    if ($stockt > $cant_max) {
       toastr()->error('Cantidad insuficiente!', 'Falló');
      return redirect()->route('livewire.entrancearts.producte');//->with('mensaje', 'no hay stock');
    } else {
      $amounttable->increment('stock', $mount);
      $entrancearts = entranceart::create($request->all());
toastr()->success('la transaccion se realizó correctamente!', 'Correcto');
      return redirect()->route('livewire.entrancearts.producte', $request);//->with('mensaje', 'deliveryart CREADA');
    }
  }

  public function storef(Request $request)
  {
    $request->validate(
      [
        'date' => 'required',
        'time' => 'required',
        'amount' => 'required',
        'id_area' => 'required',
        'id_article' => 'required',
        'description' => 'required',
      ]
    );
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();
    //   $amount=(int)$request->amount;
    $mount = (int) request('amount');
    $cant_max = (int) $amounttable->cant_max;
    $stock = $amounttable->stock;
    $stock = (int) $stock;
    $stockt = $mount + $stock;
    //incrementa el stock 
    if ($stockt > $cant_max) {
       toastr()->error('Cantidad insuficiente!', 'Falló');
      return redirect()->route('livewire.entrancearts.fuelse');//->with('mensaje', 'no hay stock');
    } else {
      $amounttable->increment('stock', $mount);
      $entrancearts = entranceart::create($request->all());
toastr()->success('la transaccion se realizó correctamente!', 'Correcto');
      return redirect()->route('livewire.entrancearts.fuelse', $request);//->with('mensaje', 'deliveryart CREADA');
    }
  }






  //aumentar explosivos
  public function storee(Request $request)
  {
    $request->validate(
      [
        'date' => 'required',
        'time' => 'required',
        'amount' => 'required',
        'id_area' => 'required',
        'id_article' => 'required',
        'description' => 'required',
      ]
    );
    $id_article = request('id_article');
    //consulta de 
    $amounttable = article::select('*')
      ->where('articles.id', '=', $id_article)->first();
    //   $amount=(int)$request->amount;
    $mount = (int) request('amount');
    $cant_max = (int) $amounttable->cant_max;
    $stock = $amounttable->stock;
    $stock = (int) $stock;
    $stockt = $mount + $stock;
    //incrementa el stock 
    if ($stockt > $cant_max) {
       toastr()->error('Cantidad insuficiente!', 'Falló');
      return redirect()->route('livewire.entrancearts.explosivese')->with('mensaje', 'no hay stock');
    } else {
      $amounttable->increment('stock', $mount);
      $entrancearts = entranceart::create($request->all());
toastr()->success('la transaccion se realizó correctamente!', 'Correcto');
      return redirect()->route('livewire.entrancearts.explosivese', $request)->with('mensaje', 'deliveryart CREADA');
    }
  }
}