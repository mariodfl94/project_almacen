<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\restrict_delivery;
use Illuminate\Http\Request;

class RestrictDeliveries extends Component
{

    public function index()
    {
        $restrict_deliverys = restrict_delivery::all();
        /*$provider = provider::pluck('name', 'id');
        $article = article::pluck('name', 'id');
      */
        return view('livewire.restrict_deliveries.restrict-deliveries', compact('restrict_deliverys'));
    }

    public function create()
    {
        $restrict_deliverys = new restrict_delivery();
        return view('livewire.restrict_deliverys.create', compact('restrict_deliverys', 'article', 'provider'));
    }
    public function exportar()
    {//Excel $excel, User $export){
        return Excel::download(new restrict_deliveryExport, 'compras.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }
    public function pdf()
    {
        //return view('livewire.areas.pdf');

        $restrict_deliverys = restrict_delivery::all();
        $provider = provider::pluck('name', 'id');
        $article = article::pluck('name', 'id');
        $pdf = Pdf::loadView('livewire.restrict_deliverys.pdf', compact('restrict_deliverys', 'article', 'provider'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {//dd($request);
        $restrict_delivery = new restrict_delivery();
        $restrict_delivery->cargo = $request->cargo;
        $restrict_delivery->article = $request->article;
        $restrict_delivery->cant_max = $request->cant_max;
        $restrict_delivery->diario = $request->diario;
        $restrict_delivery->save();

        //** $restrict_deliverys = restrict_delivery::create($request->all());
        //ver monto a aumentar      
        // $mount_max = request('amount');
        //ver id del articulo a umentar
        //  $id_article = request('id_article');


        //consulta de 
        /* $amounttable = DB::table('articles')
           ->where('articles.id', '=', $id_article);
         //incrementa el stock 
         $amounttable->increment('stock', $mount_max);*/

        toastr()->success('La restricción se insertó correctamente!', 'Correcto');
        /*SELECT articles.id
        FROM articles
        INNER JOIN restrict_deliverys ON articles.id = restrict_deliverys.id_article;*/

        //   $restrict_deliverys->update_stpck
        //redireccionar
        return back();//redirect()->route('livewire.restrict_deliverys.index', $restrict_delivery);//->with('mensaje', 'restrict_delivery CREADA');
        //  return redirect($id);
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
        $restrict_delivery = restrict_delivery::find($id);
        return view('livewire.restrict_deliverys.show')->with('restrict_delivery', $restrict_delivery);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(restrict_delivery $restrict_delivery)
    {
        $provider = provider::pluck('name', 'id');
        $article = article::pluck('name', 'id');

        return view('livewire.restrict_deliverys.edit', compact('restrict_delivery', 'provider', 'article'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, restrict_delivery $restrict_delivery)
    {

        $restrict_delivery = new restrict_delivery();
        $restrict_delivery->article = $request->article;
        $restrict_delivery->date = $request->date;
        $restrict_delivery->amount = $request->amount;
        $restrict_delivery->cost_un = $request->cost_un;
        $restrict_delivery->cost_to = $request->amount * $request->cost_un;
        $restrict_delivery->id_provider = $request->id_provider;
        $restrict_delivery->description = $request->description;

        //  $restrict_delivery->save();

        //  return $articulo;
        $restrict_delivery->update($request->all());     //redireccionar  y mensaje

        toastr()->success('La compra se modificó correctamente!', 'Correcto');
        return redirect()->route('livewire.restrict_deliverys.index', $restrict_delivery);//->with('mensaje', 'EL restrict_delivery SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(restrict_delivery $restrict_delivery)
    {
        $restrict_delivery->delete();

        toastr()->success('La compra se eliminó correctamente!', 'Correcto');
        return redirect()->route('livewire.restrict_deliverys.index', $restrict_delivery);//->with('mensaje', 'EL restrict_delivery SE ELIMINO');

    }

    public function indexppm()
    {
        $restrict_deliverys = restrict_delivery::all();
        $provider = provider::pluck('name', 'id');
        $article = article::pluck('name', 'id');
        return view('livewire.restrict_deliverys.ppm', compact('restrict_deliverys', 'provider', 'article'));
    }



    public function restrict_delivery1()
    {
        $restrict_deliverys = restrict_delivery::select('restrict_deliverys.id', 'restrict_delivery', 'cant_max', 'stores.name', 'restrict_deliverys.description')
            ->join('stores', 'restrict_deliverys.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        return view('livewire.restrict_deliverys.restrict_delivery1', compact('restrict_deliverys'));
        //  return view('livewire.restrict_deliverys.restrict_delivery1');
    }
}
