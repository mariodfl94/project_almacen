<?php

namespace App\Http\Livewire;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Models\area;
use App\Models\brand;
use App\Models\store;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;
use JeroenNoten\LaravelAdminLte\View\Components\Form\Select;
use App\Http\Middleware;

class Areas extends Component
{/*
public function __construct()
{
 $this->Middleware('can:livewire.areas.areas')->only('index'); 

}*/



    public function indexp()
    {
        $store = store::pluck('name', 'id');
        // $areas = area::all()->join('articles','areas.id_almacen','=','stores.id')->where('stores.name','=','herramientas');
        $areas = area::select('areas.id', 'area', 'cant_max', 'stores.name', 'areas.description')
            ->join('stores', 'areas.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'pulperia')
            ->get();
        return view('livewire.areas.areap', compact('areas', 'store'));
    }


    public function indext()
    {
        $store = store::pluck('name', 'id');
        //$areas = area::all();
        $areas = area::select('areas.id', 'area', 'cant_max', 'stores.name', 'areas.description')
            ->join('stores', 'areas.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'herramientas')
            ->get();
        return view('livewire.areas.areat', compact('areas', 'store'));
    }

    public function indexc()
    {
        $store = store::pluck('name', 'id');
        //$areas = area::all();
        $areas = area::select('areas.id', 'area', 'cant_max', 'stores.name', 'areas.description')
            ->join('stores', 'areas.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        return view('livewire.areas.aream', compact('areas', 'store'));
    }



    public function cantidad1()
    {
        //  $cant_ant=area::all();
        // $sum = Model::where('status', 'paid')->sum('sum_field');
        $cant_max = store::select('cant_max')
            ->where('name', '=', 'mineria');
        $cant_art = area::select('*')
            ->join('stores', 'areas.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->sum('areas.stock')
            ->get();


        if ($cant_art <= $cant_max) {

        }
        ;
        //  return view('livewire.areas.areas',compact('areas'));
    }


    public function pdf()
    {
        //return view('livewire.areas.pdf');
        $store = store::pluck('name', 'id');
        $areas = area::all();
        $pdf = Pdf::loadView('livewire.areas.pdf', compact('areas'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }
    public function createt()
    {
        $area = new Area();
        $store = store::pluck('name', 'id');
        return view('livewire.areas.createt', compact('area', 'store'));
    }

    public function createp()
    {
        $area = new Area();
        $store = store::pluck('name', 'id');
        return view('livewire.areas.createp', compact('area', 'store'));
    }

    public function createm()
    {
        $area = new Area();
        $store = store::pluck('name', 'id');
        return view('livewire.areas.createm', compact('area', 'store'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storet(Request $request)
    {
        $areas = new area();
        $areas->area = $request->area;
        $areas->cant_max = $request->cant_max;
        $areas->id_almacen = '3';
        $areas->description = $request->description;
        $areas->save();
        //  $areas = area::create($request->all());
        toastr()->success('Se inserto correctamente!', 'Correcto');
        //redireccionar
        return back();//redirect()->route('livewire.areas.edit', $areas);//->with('mensaje', 'AREA CREADA');
    }
    public function storep(Request $request)
    {
        $areas = new area();
        $areas->area = $request->area;
        $areas->cant_max = $request->cant_max;
        $areas->id_almacen = '2';
        $areas->description = $request->description;
        $areas->save();
        // $areas = area::create($request->all());
        toastr()->success('Se inserto correctamente!', 'Correcto');

        //redireccionar
        return back();//redirect()->route('livewire.areas.edit', $areas);//->with('mensaje', 'AREA CREADA');
    }

    public function storem(Request $request)
    {
        $areas = new area();
        $areas->area = $request->area;
        $areas->cant_max = $request->cant_max;
        $areas->cant_total = $request->cant_total;
        $areas->id_almacen = '1';
        $areas->description = $request->description;
        $areas->save();
        $areas = area::create($request->all());
        //  toastr()->success('Se inserto correctamente!', 'Correcto');

        //redireccionar
        return back();//redirect()->route('livewire.areas.edit', $areas);//->with('mensaje', 'AREA CREADA');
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
        $area = area::find($id);
        return view('livewire.areas.show')->with('area', $area);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(area $area)
    {
        $store = store::pluck('name', 'id');
        // return view('livewire.areas.create',compact('area','store'));

        return view('livewire.areas.edit', compact('area', 'store'));
    }

    /**php artisan jetstrap:swap livewire
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, area $area)
    {
        $request->validate(
            [
                'area' => 'required',
                'cant_max' => 'required',
                'cant_total' => 'required',
                'id_almacen' => 'required',
                'description' => 'required',
            ]
        );

        $area->update($request->all());     //redireccionar  y mensaje
        toastr()->success('Se modificó correctamente!', 'Correcto');
        return back();//redirect()->route('livewire.areas.index', $area)->with('mensaje', 'EL AREA SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(area $area)
    {
        $area->delete();
        toastr()->success('Se eliminó correctamente!', 'Correcto');

        return back();//redirect()->route('livewire.areas.index', $area)->with('mensaje', 'EL AREA SE ELIMINO');

    }


    public function area1()
    {
        $store = store::pluck('name', 'id');
        $areas = area::select('areas.id', 'area', 'cant_max', 'stores.name', 'areas.description')
            ->join('stores', 'areas.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        //    return view('home', compact('chart1'));

        return view('livewire.areas.areas1.area1', compact('areas', 'store'));
        //  return view('livewire.areas.area1');
    }

    public function area2()
    {
        $store = store::pluck('name', 'id');
        $areas = area::select('areas.id', 'area', 'cant_max', 'stores.name', 'areas.description')
            ->join('stores', 'areas.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'pulperia')
            ->get();

        return view('livewire.areas.area2.areas2', compact('areas', 'store'));
        //  return view('livewire.areas.area1');
    }


    public function area3()
    {
        $store = store::pluck('name', 'id');
        $areas = area::select('areas.id', 'area', 'cant_max', 'stores.name', 'areas.description')
            ->join('stores', 'areas.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'herramientas')
            ->get();

        return view('livewire.areas.area3.areas3', compact('areas', 'store'));
        //  return view('livewire.areas.area1');
    }
}
/*public function areaproducts(){
    $areas = area::select('*')
                ->join('areas', 'areas.', '=', 'stores.id') 
                ->where('name','=','herramientas')              
                ->get();
                return view('livewire.areas.area3.areas3',compact('areas'));*/
//  return view('livewire.areas.area1');



/*    $departments = Salary::select('department')
    ->groupBy('department')
    ->get();
return view('view_department', compact('departments'));        
}-*/