<?php

namespace App\Http\Livewire;

use App\Models\driver;
use App\Models\dumpdrunk;
use Illuminate\Http\Request;
use Livewire\Component;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\dumpdrunkExport;
use App\Imports\UsersImport;

class Dumpdrunks extends Component
{
    public function index()
    {
        $dumpdrunks = dumpdrunk::all();
        $driver = driver::pluck('name', 'id');
        return view('livewire.dumpdrunks.dumpdrunks', compact('dumpdrunks', 'driver'));
    }
    public function exportar()
    {//Excel $excel, User $export){
        return Excel::download(new dumpdrunkExport, 'volquetas.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }
    public function pdf()
    {
        //return view('livewire.areas.pdf');

        $dumpdrunks = dumpdrunk::all();
        $driver = driver::pluck('name', 'id');
        $pdf = Pdf::loadView('livewire.dumpdrunks.pdf', compact('dumpdrunks', 'driver'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }


    public function create()
    {
        $dumpdrunks = new dumpdrunk();
        $driver = driver::pluck('name', 'id');
        return view('livewire.dumpdrunks.create', compact('dumpdrunks', 'driver'));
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
                'plate' => 'required',
                'brand' => 'required',
                'color' => 'required',
                'model' => 'required',
                'capacity' => 'required',
                'id_chofer' => 'required',
            ]
        );
        //retorna vista depeticion
        //  return $request->all();

        //todo del request
        $dumpdrunks = dumpdrunk::create($request->all());
        //toast
        toastr()->success('Se inserto correctamente!', 'Correcto');
        //redireccionar
        return redirect()->route('livewire.dumpdrunks.index');// $dumpdrunks)->with('mensaje', 'dumpdrunk CREADA');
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
        $dumpdrunk = dumpdrunk::find($id);
        return view('livewire.dumpdrunks.show')->with('dumpdrunk', $dumpdrunk);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(dumpdrunk $dumpdrunk)
    {
        $driver = driver::pluck('name', 'id');
        //   return view('livewire.areas.create',compact('area','store'));

        return view('livewire.dumpdrunks.edit', compact('dumpdrunk', 'driver'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, dumpdrunk $dumpdrunk)
    {
        $request->validate(
            [
                'plate' => 'required',
                'brand' => 'required',
                'color' => 'required',
                'model' => 'required',
                'capacity' => 'required',
                'id_chofer' => 'required',
            ]
        );

        $dumpdrunk->update($request->all());     //redireccionar  y mensaje
        toastr()->success('La volqueta se modificó correctamente!', 'Correcto');
        return redirect()->route('livewire.dumpdrunks.index', $dumpdrunk);//->with('mensaje', 'EL dumpdrunk SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(dumpdrunk $dumpdrunk)
    {
        $dumpdrunk->delete();
        toastr()->success('La volqueta se eliminó correctamente!', 'Correcto');
        return redirect()->route('livewire.dumpdrunks.index', $dumpdrunk);//->with('mensaje', 'EL dumpdrunk SE ELIMINO');

    }


    public function dumpdrunk1()
    {
        $dumpdrunks = dumpdrunk::select('dumpdrunks.id', 'dumpdrunk', 'cant_max', 'stores.name', 'dumpdrunks.description')
            ->join('stores', 'dumpdrunks.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        return view('livewire.dumpdrunks.dumpdrunk1', compact('dumpdrunks'));
        //  return view('livewire.dumpdrunks.dumpdrunk1');
    }
}

