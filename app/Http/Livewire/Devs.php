<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\dev;
use App\Models\user;
use App\Models\deliveryart;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\devExport;
use App\Imports\devImport;

class Devs extends Component
{
    public function index(request $dev)
    {   $devs = dev::select('devs.id', 'articles.name','deliveryarts.date_ent', 'devs.date_dev', 'devs.description')
        ->join('deliveryarts', 'devs.id_delivery', '=', 'deliveryarts.id')
        ->join('users', 'deliveryarts.id_user', '=', 'users.id')
        ->join('articles', 'deliveryarts.id_article', '=', 'articles.id')
        //->where('name', '=', 'mineria')
        ->get();
        //$devs = dev::all();$
        
        $deliveryart = deliveryart::pluck('date_ent', 'id');//dd($dev);
        //$dumpdrunk = dumpdrunk::pluck('plate', 'id');
        return view('livewire.devs.devs', compact('devs','deliveryart'));
    }

    public function exportar()
    {//Excel $excel, User $export){
        return Excel::download(new devExport, 'devoluciones.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }
    public function pdf()
    {
        //return view('livewire.areas.pdf');

        $devs = dev::select('devs.id', 'deliveryarts.date_ent', 'devs.date_dev', 'devs.description')
        ->join('deliveryarts', 'devs.id_delivery', '=', 'deliveryarts.id')
        ->join('users', 'deliveryarts.id_user', '=', 'users.id')
        ->join('articles', 'deliveryarts.id_article', '=', 'articles.id')
        //->where('name', '=', 'mineria')
        ->get();  $pdf = Pdf::loadView('livewire.devs.pdf', compact('devs'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }


    public function create()
    {
        $devs = new dev();
        $deliveryart = deliveryart::pluck('date', 'id');
        $users = user::pluck('user', 'id');
        return view('livewire.devs.create', compact('devs', 'users', 'deliveryart'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {
        $dev = new dev();
        $dev->date_dev = $request->date_dev;
        $dev->description = $request->description;
        $dev->id_delivery = $id;
       
        $dev->save();
     //  
       // $devs = dev::create($request->all());
        //$amounttable->decrement('cant_max', $mount_max);
        toastr()->success('Se insertó correctamente!', 'Correcto');
        return redirect()->route('livewire.deliveryarts.toold', $dev);//->with('mensaje', 'exit CREADA');

       /* $id_delivery = request('amount');
$mount= dev::select('deliveryarts.amount')
->join('deliveryarts', 'devs.id_delivery', '=', 'deliveryarts.id')
->where('name', '=', 'mineria')
->get();

        
        //ver id del articulo a umentar
        $id_area = request('id_area');
        //consulta de 
        $amounttable = area::select('*')
            ->where('areas.id', '=', $id_area)->first();
        /*$cant = DB::table('areas')
        ->where('areas.id', '=', $id_area)->get();*/
      /*  $exi = area::select('areas.cant_max')
            ->where('areas.id', '=', $id_area)
            ->first();
        //incrementa el stock 
        if ($mount_max > $amounttable->cant_total) {
            toastr()->error('La cantidad maxima supera al del area', 'Error');
            return redirect()->route('livewire.devs.index');
        } else {
            $devs = dev::create($request->all());
            $amounttable->decrement('cant_max', $mount_max);
            toastr()->success('Se insertó correctamente!', 'Correcto');
            //redireccionar
            return redirect()->route('livewire.devs.index', $devs);//->with('mensaje', 'exit CREADA');
        }*/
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
        $exit = dev::find($id);
        return view('livewire.devs.show')->with('exit', $exit);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(dev $exit)
    {
        $devs = new dev();
        $deliveryart = deliveryart::pluck('date', 'id');
        $user = user::pluck('user', 'id');  
        return view('livewire.devs.edit', compact('devs', 'deliveryart', 'user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, dev $dev)
    {
//si quiero agregar fecha
       // $e=$request->
       $request->validate(
        [
            'date_dev' => 'required',
            'description' ,
            'id_delivery' => 'required',
        ]
    );

    $dev->update($request->all());  
        toastr()->success('Se modificó correctamente!', 'Correcto');
     //   $exit->update($request->all());     //redireccionar  y mensaje
        return redirect()->route('livewire.devs.index', $dev);//->with('mensaje', 'EL exit SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(dev $exit)
    {
        $exit->delete();
        toastr()->success('La devolución se eliminó correctamente!', 'Correcto');
        return redirect()->route('livewire.devs.index', $exit);//->with('mensaje', 'EL exit SE ELIMINO');

    }


    public function exit1()
    {
        $devs = dev::select('devs.id', 'exit', 'cant_max', 'stores.name', 'devs.description')
            ->join('stores', 'devs.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        return view('livewire.devs.exit1', compact('devs'));
        //  return view('livewire.devs.exit1');
    }
}
