<?php

namespace App\Http\Livewire;

use App\Models\provider;

use Illuminate\Http\Request;

use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\providerExport;
use App\Imports\UsersImport;

class Providers extends Component
{
  public function index()
  {
    $providers = provider::all();
    return view('livewire.providers.providers', compact('providers'));
  }
  public function exportar()
  {//Excel $excel, User $export){
    return Excel::download(new providerExport, 'proveedores.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf()
  {
    //return view('livewire.areas.pdf');

    $providers = provider::all();
    $pdf = Pdf::loadView('livewire.providers.pdf', compact('providers'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
  }


  public function create()
  {
    $providers = new Provider();
    //     $store=store::pluck('name','id');
    return view('livewire.providers.create', compact('providers'));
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
        'nit' => 'required',
        'address' => 'required',
        'cell' => 'required',
        'region' => 'required',
        'estatus' => 'required',
      ]
    );
    //retorna vista depeticion
    //  return $request->all();

    //todo del request
    $providers = provider::create($request->all());
    //redireccionar

    toastr()->success('El proveedor se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.providers.index', $providers);//->with('mensaje', 'provider CREADA');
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
    $provider = provider::find($id);
    return view('livewire.providers.show')->with('provider', $provider);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(provider $provider)
  {
    return view('livewire.providers.edit', compact('provider'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, provider $provider)
  {
    /* $request->validate(
         ['name'=>'required',
         'nit'=>'required',
         'address'=>'required',
         'cell'=>'required',
         'region'=>'required',
         'estatus'=>'required',
      ]);*/
    $providers = provider::findOrFail($request->id);
    $providers->name = $request->name;
    $providers->nit = $request->nit;
    $providers->address = $request->address;
    $providers->cell = $request->cell;
    $providers->region = $request->region;
    $providers->estatus = $request->estatus;

    $providers->save();

    //  return $articulo;
    $provider->update($request->all());     //redireccionar  y mensaje

    toastr()->success('El proveedor se modificó correctamente!', 'Correcto');
    return back();//redirect()->route('livewire.providers.index', $provider);//->with('mensaje', 'EL provider SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(provider $provider)
  {
    $provider->delete();

    toastr()->success('El proveedor se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.providers.index', $provider);//->with('mensaje', 'EL provider SE ELIMINO');

  }


  public function provider1()
  {
    $providers = provider::select('providers.id', 'provider', 'cant_max', 'stores.name', 'providers.description')
      ->join('stores', 'providers.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.providers.provider1', compact('providers'));
    //  return view('livewire.providers.provider1');
  }
}
