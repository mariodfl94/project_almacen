<?php

namespace App\Http\Livewire;

use App\Models\state;
use Livewire\Component;

use Illuminate\Http\Request;
class States extends Component
{
    public function index(){
        $states=state::all();
        return view('livewire.states.states',compact('states'));
    }
   
    public function create()
    {
       $states= new state();
  //     $store=store::pluck('name','id');
       return view('livewire.states.create',compact('states'));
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
           ['name'=>'required',
           'nit'=>'required',
           'address'=>'required',
           'cell'=>'required',
           'region'=>'required',
           'estatus'=>'required',
        ]);
        //retorna vista depeticion
      //  return $request->all();

        //todo del request
        $states=state::create($request->all());   
        //redireccionar
      return redirect()->route('livewire.status.edit',$states)->with('mensaje','state CREADA');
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
        $state = state::find($id);
        return view('livewire.states.show')->with('state', $state);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(state $state)
    {
        return view('livewire.tools.edit',compact('state'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, state $state)
    {
       /* $request->validate(
            ['name'=>'required',
            'nit'=>'required',
            'address'=>'required',
            'cell'=>'required',
            'region'=>'required',
            'estatus'=>'required',
         ]);*/
         $states = state::findOrFail($request->id);
         $states->name = $request->name;
         $states->nit = $request->nit;
         $states->address = $request->address;
         $states->cell = $request->cell;
         $states->region = $request->region;
         $states->estatus = $request->estatus;
 
         $states->save();
 
       //  return $articulo;
         $state->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.tools.index',$state)->with('mensaje','EL state SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(state $state)
    {
        $state->delete();
        return redirect()->route('livewire.states.index',$state)->with('mensaje','EL state SE ELIMINO');
 
    }


            public function state1(){
               $states = state::select('states.id','state','cant_max','stores.name','states.description')
                ->join('stores', 'states.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.states.state1',compact('states'));
              //  return view('livewire.states.state1');
                    }
}
