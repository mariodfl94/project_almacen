<?php

namespace App\Http\Livewire;

use App\Models\mineral;
use Livewire\Component;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\mineralExport;
use App\Imports\UsersImport;
use Barryvdh\DomPDF\Facade\Pdf;
class Minerals extends Component
{
  public function index()
  {
    $minerals = mineral::all();
    return view('livewire.minerals.minerals', compact('minerals'));
  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new mineralExport, 'mineral.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }

  public function pdf(){
    $minerals = mineral::all();
    $pdf=Pdf::loadView('livewire.minerals.pdf',compact('minerals'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
    }
  public function create()
  {
    $minerals = new mineral();
    //     $store=store::pluck('name','id');
    return view('livewire.minerals.create', compact('minerals'));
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
        'name' => 'required',
        'sigla' => 'required',
        'color' => 'required',
        'description',

      ]
    );
    //retorna vista depeticion
    //  return $request->all();

    //todo del request
    $minerals = mineral::create($request->all());

    toastr()->success('El mineral se insertó correctamente!', 'Correcto');
    //redireccionar
    return redirect()->route('livewire.minerals.index', $minerals);//->with('mensaje', 'mineral CREADA');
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
    $mineral = mineral::find($id);
    return view('livewire.minerals.show')->with('mineral', $mineral);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(mineral $mineral)
  {
    return view('livewire.minerals.edit', compact('mineral'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, mineral $mineral)
  {
    $request->validate(
      [
        'name' => 'required',
        'sigla' => 'required',
        'color' => 'required',
        'description',

      ]
    );
    /*     $minerals = mineral::findOrFail($request->id);
         $minerals->name = $request->name;
         $minerals->nit = $request->nit;
         $minerals->address = $request->address;
         $minerals->cell = $request->cell;
         $minerals->region = $request->region;
         $minerals->estatus = $request->estatus;
 
         $minerals->save();*/

    //  return $articulo;
    $mineral->update($request->all());     //redireccionar  y mensaje

    toastr()->success('El mineral se modificó correctamente!', 'Correcto');
    return redirect()->route('livewire.minerals.index', $mineral);//->with('mensaje', 'EL mineral SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(mineral $mineral)
  {
    $mineral->delete();

    toastr()->success('El mineral se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.minerals.index', $mineral);//->with('mensaje', 'EL mineral SE ELIMINO');

  }


  public function mineral1()
  {
    $minerals = mineral::select('minerals.id', 'mineral', 'cant_max', 'stores.name', 'minerals.description')
      ->join('stores', 'minerals.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.minerals.mineral1', compact('minerals'));
    //  return view('livewire.minerals.mineral1');
  }
}
