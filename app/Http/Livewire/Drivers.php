<?php

namespace App\Http\Livewire;

use App\Models\driver;
use Livewire\Component;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\driverExport;
use App\Imports\UsersImport;

class Drivers extends Component
{
    public function index()
    {
        $drivers = driver::all();
        return view('livewire.drivers.drivers', compact('drivers'));
    }
    public function exportar(){//Excel $excel, User $export){
        return Excel::download(new driverExport, 'conductor.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
}
    public function pdf()
    {
        //return view('livewire.areas.pdf');

        $drivers = driver::all();
        $pdf = Pdf::loadView('livewire.drivers.pdf', compact('drivers'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }


    public function create()
    {
        $drivers = new driver();
        //     $store=store::pluck('name','id');
        return view('livewire.drivers.create', compact('drivers'));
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
                'ci' => 'required',
                'name' => 'required',
                'lastname' => 'required',
                'address' => 'required',
                'phone' => 'required',
                'salary' => 'required',
            ]
        );
        //retorna vista depeticion
        //  return $request->all();

        //todo del request
        $drivers = driver::create($request->all());
        //redireccionar
        
        //toast
        toastr()->success('el conductor se insertó correctamente!', 'Correcto');
        
          //redireccionar
        return redirect()->route('livewire.drivers.index', $drivers);//->with('mensaje', 'driver CREADA');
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
        $driver = driver::find($id);
        return view('livewire.drivers.show')->with('driver', $driver);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(driver $driver)
    {
        return view('livewire.drivers.edit', compact('driver'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, driver $driver)
    {
        $request->validate(
            [
                'ci' => 'required',
                'name' => 'required',
                'lastname' => 'required',
                'address' => 'required',
                'phone' => 'required',
                'salary' => 'required',
            ]
        );

        $driver->update($request->all());     //redireccionar  y mensaje
        toastr()->success('El conductor se modificó correctamente!', 'Correcto');
        return redirect()->route('livewire.drivers.index', $driver);//->with('mensaje', 'EL driver SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(driver $driver)
    {
        $driver->delete();
        toastr()->success('El conductor se eliminó correctamente!', 'Correcto');
        return redirect()->route('livewire.drivers.index', $driver);//->with('mensaje', 'EL driver SE ELIMINO');

    }


    public function driver1()
    {
        $drivers = driver::select('drivers.id', 'driver', 'cant_max', 'stores.name', 'drivers.description')
            ->join('stores', 'drivers.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        return view('livewire.drivers.driver1', compact('drivers'));
        //  return view('livewire.drivers.driver1');
    }
}

