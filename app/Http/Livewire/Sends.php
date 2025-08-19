<?php

use App\Models\article;
use App\Models\send;
use App\Models\shopping;
use Livewire\Component;
use Illuminate\Http\Request;

use Illuminate\Database\Query;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\sendExport;
use App\Imports\sendImport;

class Sends extends Component
{
    public function importar(Request $request){

        $file =$request->file('import_file');
       // dd($file);
        Excel::import(new sendImport,$file);
      }
      public function index()
      {
        $sends = send::all();
        $shopping = shopping::pluck('name', 'id');
        $article = article::pluck('name', 'id');
        return view('livewire.sends.sends', compact('sends', 'shopping', 'article'));
      }
    
      public function create()
      {
        $sends = new send();
        $shopping = shopping::pluck('name', 'id');
        $article = article::pluck('name', 'id');
    
        return view('livewire.sends.create', compact('sends', 'article', 'shopping'));
      }
      public function exportar()
      {//Excel $excel, User $export){
        return Excel::download(new sendExport, 'compras.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
      }
      public function pdf()
      {
        //return view('livewire.areas.pdf');
    
        $sends = send::all();
        $shopping = shopping::pluck('name', 'id');
        $article = article::pluck('name', 'id');
        $pdf = Pdf::loadView('livewire.sends.pdf', compact('sends', 'article', 'shopping'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
      }
    
      /**
       * Store a newly created resource in storage.
       *
       * @param  \Illuminate\Http\Request  $request
       * @return \Illuminate\Http\Response
       */
      public function store(Request $request)
      {
        $send = new send();
        $send->article = $request->article;
        $send->date = $request->date;
        $send->amount = $request->amount;
        $send->cost_un = $request->cost_un;
        $send->cost_to = $request->amount * $request->cost_un;
        $send->id_shopping = $request->id_shopping;
        $send->description = $request->description;
    
        $send->save();
    
        //** $sends = send::create($request->all());
    
        //ver monto a aumentar      
        // $mount_max = request('amount');
        //ver id del articulo a umentar
        //  $id_article = request('id_article');
    
    
        //consulta de 
        /* $amounttable = DB::table('articles')
           ->where('articles.id', '=', $id_article);
         //incrementa el stock 
         $amounttable->increment('stock', $mount_max);*/
    
        toastr()->success('La compra se insertó correctamente!', 'Correcto');
        /*SELECT articles.id
        FROM articles
        INNER JOIN sends ON articles.id = sends.id_article;*/
    
        //   $sends->update_stpck
        //redireccionar
        return redirect()->route('livewire.sends.index', $send);//->with('mensaje', 'send CREADA');
        //  return redirect($id);
      }
    
    
    
      public function view_sends(Request $request)
      { //dd($request);
        $ud = $request->query('id');
    $i=0;
        foreach($ud as $id){
        $sends[] = send::select('*')->where('sends.id', '=', $ud[$i])->first();
        $i++;
        
      //  return $sends;  
      }return view('livewire.sends.form')->with('sends', $sends);
      
      
    //    
      }
    
    
    
      public function show($id)
      {
        //registros de 1 mas a detalle
        $send = send::find($id);
        return view('livewire.sends.show')->with('send', $send);
      }
    
      /**
       * Show the form for editing the specified resource.
       *
       * @param  int  $id
       * @return \Illuminate\Http\Response
       */
      public function edit(send $send)
      {
        $shopping = shopping::pluck('name', 'id');
        $article = article::pluck('name', 'id');
    
        return view('livewire.sends.edit', compact('send', 'shopping', 'article'));
      }
    
      /**
       * Update the specified resource in storage.
       *
       * @param  \Illuminate\Http\Request  $request
       * @param  int  $id
       * @return \Illuminate\Http\Response
       */
      public function update(Request $request, send $send)
      {
    
        $send = new send();
        $send->article = $request->article;
        $send->date = $request->date;
        $send->amount = $request->amount;
        $send->cost_un = $request->cost_un;
        $send->cost_to = $request->amount * $request->cost_un;
        $send->id_shopping = $request->id_shopping;
        $send->description = $request->description;
    
        //  $send->save();
    
        //  return $articulo;
        $send->update($request->all());     //redireccionar  y mensaje
    
        toastr()->success('La compra se modificó correctamente!', 'Correcto');
        return redirect()->route('livewire.sends.index', $send);//->with('mensaje', 'EL send SE MODIFICO');
      }
    
      /**
       * Remove the specified resource from storage.
       *
       * @param  int  $id
       * @return \Illuminate\Http\Response
       */
      public function destroy(send $send)
      {
        $send->delete();
    
        toastr()->success('La compra se eliminó correctamente!', 'Correcto');
        return redirect()->route('livewire.sends.index', $send);//->with('mensaje', 'EL send SE ELIMINO');
    
      }
    
      public function indexppm()
      {
        $sends = send::all();
        $shopping = shopping::pluck('name', 'id');
        $article = article::pluck('name', 'id');
        return view('livewire.sends.ppm', compact('sends', 'shopping', 'article'));
      }
    
    
    
      public function send1()
      {
        $sends = send::select('sends.id', 'send', 'cant_max', 'stores.name', 'sends.description')
          ->join('stores', 'sends.id_almacen', '=', 'stores.id')
          ->where('name', '=', 'mineria')
          ->get();
    
        return view('livewire.sends.send1', compact('sends'));
        //  return view('livewire.sends.send1');
      }
    }
    
