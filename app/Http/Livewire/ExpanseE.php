<?php

namespace App\Http\Livewire;

use App\Models\expanse_e;
use App\Models\explosive;
use App\Models\User;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ExpanseE extends Component
{
    public function index(){
        $expss=expanse_e::all();
         $user=user::pluck('name','id');  
         $explosive=explosive::pluck('name','id');
      //   return $expanse_es;
        return view('livewire.expansee.expanse_e',compact('expss','user','explosive'));
    }
   
    public function pdf(){
      //return view('livewire.areas.pdf');
      
      $expanse_es = expanse_e::all();
      $user=User::pluck('name','id');
      $explosive=explosive::pluck('name','id');
//$pdf=PDF::loadView('livewire.expanse_es.pdf',compact('expanse_es','user','explosive'));
    //  return $pdf->stream();
      //return $pdf->download('invoice.pdf');
      }


    public function create()
    {

      $expanse_es= new expanse_e();
      //     $store=store::pluck('name','id');
      $user=User::pluck('name','id');
      $explosive=explosive::pluck('name','id');
          return view('livewire.expansee.create',compact('expanse_es','user','explosive'));
            }
    public function store(Request $request)
    {
        $request->validate(
           ['id',
           'date',
           'use',
           'destiny',
           'amount',
           'id_explosive$explosive',
           'id_user',
           'description'
          
       ]);
        
      $mount_max=  (double)request('amount');
      //ver id del articulo a umentar
      $id_explosive=request('id_explosive');
//consulta de 
      $amounttable = explosive::select('*')
      ->where('explosives.id','=',$id_explosive)->first();     
//incrementa el stock 
  $cant=(int)$amounttable->amount_t;
  if($mount_max > $cant){
    return redirect()->route('livewire.expansee.create')->with('mensaje','No se puede crear stock');
  }else{
    $expanse_es=expanse_e::create($request->all());     
        //redireccionar
        $amounttable->decrement('amount_t', $mount_max);
      return redirect()->route('livewire.explosives.index',$expanse_es)->with('mensaje','expanse_e CREADA');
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
        $expanse_e = expanse_e::find($id);
        return view('livewire.expanse_es.show')->with('expanse_e', $expanse_e);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(expanse_e $expanse_e)
    {        $user=User::pluck('area','id');
        $explosive=explosive::pluck('name','id');
         return view('livewire.expanse_es.edit',compact('expanse_e','user','explosive$explosive'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, expanse_e $expanse_e)
    {
      $request->validate(
        ['id',
        'date',
        'use',
        'destiny',
        'amount',
        'id_explosive$explosive',
        'id_user',
        'description'
       
    ]);
       //  return $articulo;
         $expanse_e->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.expansee.index',$expanse_e)->with('mensaje','EL expanse_e SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(expanse_e $expanse_e)
    {
        $expanse_e->delete();
        return redirect()->route('livewire.expansee.index',$expanse_e)->with('mensaje','EL expanse_e SE ELIMINO');
 
    }


            public function expanse_e1(){
               $expanse_es = expanse_e::select('expanse_es.id','expanse_e','cant_max','stores.name','expanse_es.description')
                ->join('stores', 'expanse_es.id_almacen', '=', 'stores.id') 
                ->where('name','=','mineria')              
                ->get();
            
                return view('livewire.expanse_es.expanse_e1',compact('expanse_es'));
              //  return view('livewire.expanse_es.expanse_e1');
                    }
                }