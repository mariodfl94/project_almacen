<?php

namespace App\Http\Livewire;


use App\Models\worker;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Livewire\Component;

class Workers extends Component
{
    public function index(){
        $workers=worker::all();
        return view('livewire.workers.workers',compact('workers'));
    }


    public function create()
    {
       $worker= new worker();
    
   //    $store=store::pluck('name','id');
       return view('livewire.workers.create',compact('worker'));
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
            ['ci'=>'required',
            'name'=>'required',
            'surname'=>'required',
            'sueldo'=>'required',
            'cargo'=>'required',
            'comunity'=>'required',
            'address',
            'contacts',
         ]);
         //todo del request
         $workers=worker::create($request->all());   
         //redireccionar
       return redirect()->route('livewire.users.create',$workers)->with('mensaje','trabajador CREADA');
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
        $worker = worker::find($id);
        return view('livewire.workers.show')->with('worker', $worker);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(worker $worker)
    {    $roles=Role::all();//pluck('name','id');
       // return view('livewire.workers.create',compact('worker','store'));
    
        return view('livewire.workers.edit',compact('worker','roles'));
    }

    /**php artisan jetstrap:swap livewire
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, worker $worker)
    { $worker->roles()->sync( $request->$worker);
return redirect()->route('livewire.workers.edit',$worker)->with('info','se asigno nuevo rol');

        /*$request->validate(
            ['ci'=>'required',
            'name'=>'required',
            'surname'=>'required',
            'sueldo'=>'required',
            'cargo'=>'required',
            'address'=>'required',
            'contacts'=>'required',
            //'id'=>'required',
            'email'=>'required',
            'password'=>'required'
         ]);
       
         $worker->update($request->all());     //redireccionar  y mensaje
         return redirect()->route('livewire.workers.index',$worker)->with('mensaje','EL worker SE MODIFICO');
        */ }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(worker $worker)
    {
        $worker->delete();
        return redirect()->route('livewire.workers.index',$worker)->with('mensaje','EL worker SE ELIMINO');
 
    }
}
