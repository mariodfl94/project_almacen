<?php

namespace App\Http\Livewire;

use App\Models\entry;
use App\Models\mineral;
use App\Models\area;
use Livewire\Component;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\entryExport;
use App\Imports\UsersImport;

class Entries extends Component
{
  public function index()
  {
    $entries = entry::all();
    $area = area::pluck('area', 'id');
    $mineral = mineral::pluck('name', 'id');
    return view('livewire.entries.entries', compact('entries', 'area', 'mineral'));
    // return view('livewire.entries.entries', compact('entries'));
  }

  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new entryExport, 'entrada_mineral.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf(Request $request)
  {
    //return view('livewire.areas.pdf');

    $entries = entry::all();
    $area = area::pluck('area', 'id');
    $mineral = mineral::pluck('name', 'id');
    $pdf = Pdf::loadView('livewire.entries.pdf', compact('entries', 'area', 'mineral'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }


  public function create()
  {
    $entries = new entry();
    $area = area::pluck('area', 'id');
    $mineral = mineral::pluck('name', 'id');
    return view('livewire.entries.create', compact('entries', 'area', 'mineral'));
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
        'date' => 'required',
        'amount' => 'required',
        'id_mineral' => 'required',
        'id_area' => 'required',
        'observaciones',

      ]
    );
    //retorna vista depeticion
    //  return $request->all();

    //todo del request

    // $entries = entry::create($request->all());
    //redireccionar

    //ver monto a aumentar      
    $mount_max = request('amount');
    //ver id del articulo a umentar
    $id_area = request('id_area');
    //consulta de 
    $amounttable = area::select('*')->where('areas.id', '=', $id_area)->first();
    //incrementa el stock 
    if ($mount_max > $amounttable->cant_total) {
      toastr()->error('la cantidad establecida excede a la cantidad', 'Error escoja otra area!');
      return redirect()->route('livewire.entries.index');
    } else if (($mount_max + $amounttable->cant_max) > $amounttable->cant_total) {
      toastr()->error('la cantidad sumada excede a la cantidad del area', 'Error escoja otra area!');
      return redirect()->route('livewire.entries.index');
    } else {
      $entries = entry::create($request->all());
      $amounttable->increment('cant_max', $mount_max);
      // $amounttable->decrement('cant_max', $mount_max);
      toastr()->success('Se insertó correctamente!', 'Correcto');
      //redireccionar
      return redirect()->route('livewire.entries.index', $entries);//->with('mensaje', 'exit CREADA');
    }
  }


  public function show($id)
  {
    //registros de 1 mas a detalle
    $entry = entry::find($id);
    return view('livewire.entries.show')->with('entry', $entry);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(entry $entry)
  {
    $area = store::pluck('area', 'id');
    $mineral = mineral::pluck('name', 'id');
    return view('livewire.tools.edit', compact('entry', 'area', 'mineral'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, entry $entry)
  {
    /* $request->validate(
         ['name'=>'required',
         'nit'=>'required',
         'address'=>'required',
         'cell'=>'required',
         'region'=>'required',
         'estatus'=>'required',
      ]);*/
    $entries = entry::findOrFail($request->id);
    $entries->name = $request->name;
    $entries->nit = $request->nit;
    $entries->address = $request->address;
    $entries->cell = $request->cell;
    $entries->region = $request->region;
    $entries->estatus = $request->estatus;

    $entries->save();

    //  return $articulo;
    $entry->update($request->all());     //redireccionar  y mensaje
    toastr()->success('La transacción se realizó correctamente!', 'Correcto');
    return redirect()->route('livewire.tools.index', $entry);//->with('mensaje', 'EL entry SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(entry $entry)
  {
    $entry->delete();
    toastr()->success('La transacción se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.entries.index', $entry);//->with('mensaje', 'EL entry SE ELIMINO');
  }


  public function entry1()
  {
    $entries = entry::select('entries.id', 'entry', 'cant_max', 'stores.name', 'entries.description')
      ->join('stores', 'entries.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.entries.entry1', compact('entries'));
    //  return view('livewire.entries.entry1');
  }
}
