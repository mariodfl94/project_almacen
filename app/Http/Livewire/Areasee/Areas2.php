<?php

namespace App\Http\Livewire;

use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Http\Request;
use App\Models\area;
use App\Models\store;
class Areas2 extends Component
{
 
    public function index(){
        $areas=area::all();
        return view('livewire.areas.areas',compact('areas'));
    }
   
    public function create()
    {
       $area= new Area();
       $store=store::pluck('name','id');
       return view('livewire.areas.create',compact('area','store'));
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
           ['area'=>'required',
           'cant_max'=>'required',
           'id_almacen'=>'required',
           'description'=>'required',
        ]);
        //retorna vista depeticion
        //return $request->all();

        //todo del request
        $areas=area::create($request->all());   
        //redireccionar
        return redirect()->route('livewire.areas.edit',$areas)->with('mensaje','AREA CREADA');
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
        return view('livewire.areas.edit',compact('area'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, area $area)
    {
        $request->validate(
            ['area'=>'required',
            'cant_max'=>'required',
            'id_almacen'=>'required',
            'description'=>'required',
         ]);
       
         $area->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.areas.edit',$area)->with('mensaje','EL AREA SE MODIFICO');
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
        return redirect()->route('livewire.areas.index',$area)->with('mensaje','EL AREA SE ELIMINO');
 
    }


            public function area1(){
               $areas = area::select('areas.id','area','cant_max','stores.name','areas.description')
                ->join('stores', 'areas.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.areas.area1',compact('areas'));
              //  return view('livewire.areas.area1');
                    }
/*    $departments = Salary::select('department')
    ->groupBy('department')
    ->get();
return view('view_department', compact('departments'));        
}-*/
}