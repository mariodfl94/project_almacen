<?php

namespace App\Http\Livewire;

use App\Models\expanse_c;
use App\Models\fuel;
use App\Models\User;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ExpanseC extends Component
{
    public function index(){
        $expanse_cs=expanse_c::all();
         $user=user::pluck('name','id');  
         $fuel=fuel::pluck('name','id');
        return view('livewire.expansec.expanse_c',compact('expanse_cs','user','fuel'));
    }
   
    public function pdf(){
      //return view('livewire.areas.pdf');
      
      $expanse_cs = expanse_c::all();
      $user=User::pluck('name','id');
      $fuel=fuel::pluck('name','id');
      $pdf=PDF::loadView('livewire.expanse_cs.pdf',compact('expanse_cs','user','fuel'));
      return $pdf->stream();
      //return $pdf->download('invoice.pdf');
      }


    public function create()
    {

      $expanse_cs= new expanse_c();
      //     $store=store::pluck('name','id');
      $user=User::pluck('name','id');
      $fuel=fuel::pluck('name','id');
          return view('livewire.expansec.create',compact('expanse_cs','user','fuel'));
            }
    public function store(Request $request)
    {
        $request->validate(
           ['id',
           'date',
           'use',
           'destiny',
           'amount',
           'id_fuel$fuel',
           'id_user',
           'description'
          
       ]);
        
      $mount_max=  (double)request('amount');
      //ver id del articulo a umentar
      $id_fuel=request('id_fuel');
//consulta de 
      $amounttable = fuel::select('*')
      ->where('fuels.id','=',$id_fuel)->first();     
//incrementa el stock 
  $cant=(int)$amounttable->amount_t;
  if($mount_max > $cant){
    return redirect()->route('livewire.expansec.create')->with('mensaje','No se puede crear stock');
  }else{
    $expanse_cs=expanse_c::create($request->all());     
        //redireccionar
        $amounttable->decrement('amount_t', $mount_max);
      return redirect()->route('livewire.fuels.index',$expanse_cs)->with('mensaje','expanse_c CREADA');
  }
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
        $expanse_c = expanse_c::find($id);
        return view('livewire.expanse_cs.show')->with('expanse_c', $expanse_c);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(expanse_c $expanse_c)
    {        $user=User::pluck('area','id');
        $fuel=fuel::pluck('name','id');
         return view('livewire.expanse_cs.edit',compact('expanse_c','user','fuel$fuel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, expanse_c $expanse_c)
    {
      $request->validate(
        ['id',
        'date',
        'use',
        'destiny',
        'amount',
        'id_fuel$fuel',
        'id_user',
        'description'
       
    ]);
       //  return $articulo;
         $expanse_c->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.expansec.index',$expanse_c)->with('mensaje','EL expanse_c SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(expanse_c $expanse_c)
    {
        $expanse_c->delete();
        return redirect()->route('livewire.expansec.index',$expanse_c)->with('mensaje','EL expanse_c SE ELIMINO');
 
    }


            public function expanse_c1(){
               $expanse_cs = expanse_c::select('expanse_cs.id','expanse_c','cant_max','stores.name','expanse_cs.description')
                ->join('stores', 'expanse_cs.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.expanse_cs.expanse_c1',compact('expanse_cs'));
              //  return view('livewire.expanse_cs.expanse_c1');
                    }
                }