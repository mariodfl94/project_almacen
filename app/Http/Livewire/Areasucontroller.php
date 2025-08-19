<?php

namespace App\Http\Livewire;


use Livewire\Component;
use Illuminate\Http\Request;
use App\Models\area as areass;
use App\Models\store;
class Areasucontroller extends Component
{
 
    public function index(){
        $areas=areass::all();
        return view('livewire.areas.areas1.area1',compact('areas'));
    }
   
    public function create()
    {
      $area= new Areass();
      $store=store::pluck('name','id');
      return view('livewire.areas.areas1.ucreate',compact('area','store'));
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
        $areas=areass::create($request->all());   
        //redireccionar
        return redirect()->route('livewire.areas.areas1.uedit',$areas)->with('mensaje','AREA CREADA');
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
        $area = areass::find($id);
        return view('livewire.areas.show')->with('area', $area);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(areass $area)
    {
        return view('livewire.areas.area1.edit',compact('area'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, areass $area)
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
    public function destroy(areass $area)
    {
        $area->delete();
        return redirect()->route('livewire.areas.index',$area)->with('mensaje','EL AREA SE ELIMINO');
 
    }


            public function area1(){
               $areas = areass::select('areas.id','area','cant_max','stores.name','areas.description')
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