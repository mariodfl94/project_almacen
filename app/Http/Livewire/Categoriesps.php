<?php

namespace App\Http\Livewire;

use App\Models\categoriesp;
use Livewire\Component;

class categoriesps extends Component
{
    public function index(){
        $categoriesps=categoriesp::all();
        return view('livewire.categoriesps.categoriesps',compact('categoriesps'));
    }
   
    public function create()
    {
       $categoriesps= new categoriesp();
  //     $store=store::pluck('name','id');
       return view('livewire.categoriesps.create',compact('categoriesps'));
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
           ['categoriesps'=>'required'
        ]);
        //retorna vista depeticion
      //  return $request->all();

        //todo del request
        $categoriesps=categoriesp::create($request->all());   
        //redireccionar
      return redirect()->route('livewire.categoriesps.index',$categoriesps)->with('mensaje','Categoria creada');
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
        $categoriesp = categoriesp::find($id);
        return view('livewire.categoriesps.show')->with('categoriesp', $categoriesp);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(categoriesp $categoriesp)
    {
        return view('livewire.categoriesps.edit',compact('categoriesp'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, categoriesp $categoriesp)
    {
       /* $request->validate(
            ['name'=>'required',
            'nit'=>'required',
            'address'=>'required',
            'cell'=>'required',
            'region'=>'required',
            'estatus'=>'required',
         ]);*/
         $categoriesps = categoriesp::findOrFail($request->id);
         $categoriesps->name = $request->name;
         $categoriesps->nit = $request->nit;
         $categoriesps->address = $request->address;
         $categoriesps->cell = $request->cell;
         $categoriesps->region = $request->region;
         $categoriesps->estatus = $request->estatus;
 
         $categoriesps->save();
 
       //  return $articulo;
         $categoriesp->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.categoriesps.index',$categoriesp)->with('mensaje','EL categoriesp SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(categoriesp $categoriesp)
    {
        $categoriesp->delete();
        return redirect()->route('livewire.categoriesps.index',$categoriesp)->with('mensaje','EL categoriesp SE ELIMINO');
 
    }


            public function categoriesp1(){
               $categoriesps = categoriesp::select('categoriesps.id','categoriesp','cant_max','stores.name','categoriesps.description')
                ->join('stores', 'categoriesps.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.categoriesps.categoriesp1',compact('categoriesps'));
              //  return view('livewire.categoriesps.categoriesp1');
                    }
}
