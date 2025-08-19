<?php

namespace App\Http\Livewire;

use App\Models\dumpdrunk;
use App\Models\area;
use App\Models\exits as ModelsExits;
use Illuminate\Http\Request;
use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\exitExport;
use App\Imports\UsersImport;

class Exits extends Component
{
    public function index()
    {
        $exits = ModelsExits::all();
        $area = area::pluck('area', 'id');
        $dumpdrunk = dumpdrunk::pluck('plate', 'id');
        return view('livewire.exits.exits', compact('exits', 'area', 'dumpdrunk'));
    }

    public function exportar()
    {//Excel $excel, User $export){
        return Excel::download(new exitExport, 'salida_mineral.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }
    public function pdf(Request $request)
    {
        //return view('livewire.areas.pdf');

        $exits = ModelsExits::all();
        $area = area::pluck('area', 'id');
        $dumpdrunk = dumpdrunk::pluck('plate', 'id');
        $pdf = Pdf::loadView('livewire.exits.pdf', compact('exits', 'area', 'dumpdrunk'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }


    public function create()
    {
        $exits = new ModelsExits();
        $area = area::pluck('area', 'id');
        $dumpdrunk = dumpdrunk::pluck('plate', 'id');
        return view('livewire.exits.create', compact('exits', 'area', 'dumpdrunk'));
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
                'destiny' => 'required',
                'id_area' => 'required',
                'id_volqueta' => 'required',
                'description' => 'required',
            ]
        );
        //retorna vista depeticion
        //  return $request->all();

        // del request

        //ver monto a aumentar      
        $mount_max = request('amount');
        //ver id del articulo a umentar
        $id_area = request('id_area');
        //consulta de 
        $amounttable = area::select('*')
            ->where('areas.id', '=', $id_area)->first();
        /*$cant = DB::table('areas')
        ->where('areas.id', '=', $id_area)->get();*/
        $exi = area::select('areas.cant_max')
            ->where('areas.id', '=', $id_area)
            ->first();
        //incrementa el stock 
        if ($mount_max > $amounttable->cant_total) {
            toastr()->error('La cantidad maxima supera al del area', 'Error');
            return redirect()->route('livewire.exits.index');
        } else {
            $exits = ModelsExits::create($request->all());
            $amounttable->decrement('cant_max', $mount_max);
            toastr()->success('Se insertó correctamente!', 'Correcto');
            //redireccionar
            return redirect()->route('livewire.exits.index', $exits);//->with('mensaje', 'exit CREADA');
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
        $exit = ModelsExits::find($id);
        return view('livewire.exits.show')->with('exit', $exit);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(ModelsExits $exit)
    {
        $area = area::pluck('area', 'id');
        $dumpdrunk = dumpdrunk::pluck('plate', 'id');
        return view('livewire.exits.edit', compact('exit', 'area', 'dumpdrunk'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, ModelsExits $exit)
    {
        $request->validate(
            [
                'date' => 'required',
                'amount' => 'required',
                'destiny' => 'required',
                'id_area' => 'required',
                'id_volqueta' => 'required',
                'description' => 'required',
            ]
        );
        toastr()->success('Se modificó correctamente!', 'Correcto');
        $exit->update($request->all());     //redireccionar  y mensaje
        return redirect()->route('livewire.exits.index', $exit);//->with('mensaje', 'EL exit SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(ModelsExits $exit)
    {
        $exit->delete();
        toastr()->success('La transacción se eliminó correctamente!', 'Correcto');
        return redirect()->route('livewire.exits.index', $exit);//->with('mensaje', 'EL exit SE ELIMINO');

    }


    public function exit1()
    {
        $exits = ModelsExits::select('exits.id', 'exit', 'cant_max', 'stores.name', 'exits.description')
            ->join('stores', 'exits.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        return view('livewire.exits.exit1', compact('exits'));
        //  return view('livewire.exits.exit1');
    }
}
