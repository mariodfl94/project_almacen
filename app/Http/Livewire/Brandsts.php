<?php

namespace App\Http\Livewire;
use App\Models\brandst;
use Livewire\Component;

class Brandsts extends Component
{
    public function index(){
        $brandsts=brandst::all();
        return view('livewire.brandsts.brandsts',compact('brandsts'));
    }
   
    public function create()
    {
       $brandsts= new brandst();
  //     $store=store::pluck('name','id');
       return view('livewire.brandsts.create',compact('brandsts'));
    }

    public function store(Request $request)
    {
        $request->validate(
           ['brandst'=>'required',
        ]);
        //retorna vista depeticion
      //  return $request->all();

        //todo del request
        $brandsts=brandst::create($request->all());   
        //redireccionar
      return redirect()->route('livewire.brandsts.index')->with('mensaje','Marca CREADA');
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
        $brandst = brandst::find($id);
        return view('livewire.brandsts.show')->with('brandst', $brandst);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(brandst $brandst)
    {
        return view('livewire.tools.edit',compact('brandst'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, brandst $brandst)
    {
       /* $request->validate(
            ['name'=>'required',
            'nit'=>'required',
            'address'=>'required',
            'cell'=>'required',
            'region'=>'required',
            'estatus'=>'required',
         ]);*/
         $brandsts = brandst::findOrFail($request->id);
         $brandsts->name = $request->name;
         $brandsts->nit = $request->nit;
         $brandsts->address = $request->address;
         $brandsts->cell = $request->cell;
         $brandsts->region = $request->region;
         $brandsts->estatus = $request->estatus;
 
         $brandsts->save();
 
       //  return $articulo;
         $brandst->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.tools.index',$brandst)->with('mensaje','EL brandst SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(brandst $brandst)
    {
        $brandst->delete();
        return redirect()->route('livewire.brandsts.index',$brandst)->with('mensaje','EL brandst SE ELIMINO');
 
    }


            public function brandst1(){
               $brandsts = brandst::select('brandsts.id','brandst','cant_max','stores.name','brandsts.description')
                ->join('stores', 'brandsts.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.brandsts.brandst1',compact('brandsts'));
              //  return view('livewire.brandsts.brandst1');
                    }
                }