<?php

namespace App\Http\Livewire;

use App\Models\article;
use App\Models\deliverypul;
use App\Models\User;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class Deliverypuls extends Component
{
  public function index()
  {
    $deliverypuls = deliverypul::all();
    return view('livewire.deliverypuls.deliverypuls', compact('deliverypuls'));
  }
  public function pdf()
  {
    //return view('livewire.areas.pdf');

    $deliverypuls = deliverypul::all();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.deliverypuls.pdf', compact('deliverypuls', 'user', 'article'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }
  public function create()
  {
    $deliverypuls = new deliverypul();
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliverypuls.create', compact('deliverypuls', 'user', 'article'));
  }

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
        'description' => 'required',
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
    //incrementa el stock 

    $moiu = (int) $amounttable->cant_max;

    if ($moiu < 0) {
      return redirect()->route('livewire.deliverypuls.create')->with('mensaje', 'no hay stock');

    } else {
      $deliverypuls = deliverypul::create($request->all());
      $amounttable->decrement('stock', $mount_max);
      return redirect()->route('livewire.deliverypuls.index', $deliverypuls)->with('mensaje', 'deliverypul CREADA');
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
    $deliverypul = deliverypul::find($id);
    return view('livewire.deliverypuls.show')->with('deliverypul', $deliverypul);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(deliverypul $deliverypul)
  {
    $user = user::pluck('name', 'id');
    $article = article::pluck('name', 'id');
    return view('livewire.deliverypuls.edit', compact('deliverypul', 'user', 'article'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, deliverypul $deliverypul)
  {
    $request->validate(
      [
        'date_ent' => 'required',
        'time' => 'required',
        'id_user' => 'required',
        'id_article' => 'required',
        'amount' => 'required',
        'date_dev' => 'required',
        'description' => 'required',
      ]
    );

    //  return $articulo;
    $deliverypul->update($request->all());     //redireccionar  y mensaje
    return redirect()->route('livewire.deliverypuls.index', $deliverypul)->with('mensaje', 'EL deliverypul SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(deliverypul $deliverypul)
  {
    $deliverypul->delete();
    return redirect()->route('livewire.deliverypuls.index', $deliverypul)->with('mensaje', 'EL deliverypul SE ELIMINO');

  }


  public function deliverypul1()
  {
    $deliverypuls = deliverypul::select('deliverypuls.id', 'deliverypul', 'cant_max', 'stores.name', 'deliverypuls.description')
      ->join('stores', 'deliverypuls.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.deliverypuls.deliverypul1', compact('deliverypuls'));
    //  return view('livewire.deliverypuls.deliverypul1');
  }




}