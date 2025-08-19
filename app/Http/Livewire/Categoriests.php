<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\categoriest;
class Categoriests extends Component
{
 
    public function index(){
        $categoriests=categoriest::all();
        return view('livewire.categoriests.categoriests',compact('categoriests'));
    }
   
    public function create()
    {
       $categoriests= new categoriest();
  //     $store=store::pluck('name','id');
       return view('livewire.categoriests.create',compact('categoriests'));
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
           ['categoriests'=>'required'
        ]);
        //retorna vista depeticion
      //  return $request->all();

        //todo del request
        $categoriests=categoriest::create($request->all());   
        //redireccionar
      return redirect()->route('livewire.categoriests.index',$categoriests)->with('mensaje','Categoria creada');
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
        $categoriest = categoriest::find($id);
        return view('livewire.categoriests.show')->with('categoriest', $categoriest);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(categoriest $categoriest)
    {
        return view('livewire.categoriests.edit',compact('categoriest'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, categoriest $categoriest)
    {
       /* $request->validate(
            ['name'=>'required',
            'nit'=>'required',
            'address'=>'required',
            'cell'=>'required',
            'region'=>'required',
            'estatus'=>'required',
         ]);*/
         $categoriests = categoriest::findOrFail($request->id);
         $categoriests->name = $request->name;
         $categoriests->nit = $request->nit;
         $categoriests->address = $request->address;
         $categoriests->cell = $request->cell;
         $categoriests->region = $request->region;
         $categoriests->estatus = $request->estatus;
 
         $categoriests->save();
 
       //  return $articulo;
         $categoriest->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.categoriests.index',$categoriest)->with('mensaje','EL categoriest SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(categoriest $categoriest)
    {
        $categoriest->delete();
        return redirect()->route('livewire.categoriests.index',$categoriest)->with('mensaje','EL categoriest SE ELIMINO');
 
    }


            public function categoriest1(){
               $categoriests = categoriest::select('categoriests.id','categoriest','cant_max','stores.name','categoriests.description')
                ->join('stores', 'categoriests.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.categoriests.categoriest1',compact('categoriests'));
              //  return view('livewire.categoriests.categoriest1');
                    }
}

