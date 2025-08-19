<?php

namespace App\Http\Livewire;
use App\Models\brandsp;
use Livewire\Component;

class Brandsps extends Component
{
    public function index(){
        $brandsps=brandsp::all();
        return view('livewire.brandsps.brandsps',compact('brandsps'));
    }

    public function create()
    {
       $brandsps= new brandsp();
  //     $store=store::pluck('name','id');
       return view('livewire.brandsps.create',compact('brandsps'));
    }

    public function store(Request $request)
    {
        $request->validate(
           ['brandsp'=>'required',
        ]);
        //retorna vista depeticion
      //  return $request->all();

        //todo del request
        $brandsps=brandsp::create($request->all());   
        //redireccionar
      return redirect()->route('livewire.brandsps.index')->with('mensaje','Marca CREADA');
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
        $brandsp = brandsp::find($id);
        return view('livewire.brandsps.show')->with('brandsp', $brandsp);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(brandsp $brandsp)
    {
        return view('livewire.tools.edit',compact('brandsp'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, brandsp $brandsp)
    {
       /* $request->validate(
            ['name'=>'required',
            'nit'=>'required',
            'address'=>'required',
            'cell'=>'required',
            'region'=>'required',
            'estatus'=>'required',
         ]);*/
         $brandsps = brandsp::findOrFail($request->id);
         $brandsps->name = $request->name;
         $brandsps->nit = $request->nit;
         $brandsps->address = $request->address;
         $brandsps->cell = $request->cell;
         $brandsps->region = $request->region;
         $brandsps->estatus = $request->estatus;
 
         $brandsps->save();
 
       //  return $articulo;
         $brandsp->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.tools.index',$brandsp)->with('mensaje','EL brandsp SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(brandsp $brandsp)
    {
        $brandsp->delete();
        return redirect()->route('livewire.brandsps.index',$brandsp)->with('mensaje','EL brandsp SE ELIMINO');
 
    }


            public function brandsp1(){
               $brandsps = brandsp::select('brandsps.id','brandsp','cant_max','stores.name','brandsps.description')
                ->join('stores', 'brandsps.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.brandsps.brandsp1',compact('brandsps'));
              //  return view('livewire.brandsps.brandsp1');
                    }

}
