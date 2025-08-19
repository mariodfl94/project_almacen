<?php

namespace App\Http\Livewire;

use App\Models\brand;
use Livewire\Component;
//use Maatwebsite\Excel\Excel;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\brandExport;
use App\Imports\UsersImport;

use Barryvdh\DomPDF\Facade\Pdf;

class Brands extends Component
{
    /*   public $data, $name, $phone, $selected_id;
       public $updateMode = false;
   
       public function render()
       {
           $this->data = brand::all();
           return view('livewire.brands.brands');
       }
   
       private function resetInput()
       {
           $this->name = null;
           $this->phone = null;
       }
   
       public function store()
       {
           $this->validate([
               'name' => 'required|min:5',
               'phone' => 'required'
           ]);
   
           brand::create([
               'name' => $this->name,
               'phone' => $this->phone
           ]);
   
           $this->resetInput();
       }
   
       public function edit($id)
       {
           $record = brand::findOrFail($id);
   
           $this->selected_id = $id;
           $this->name = $record->name;
           $this->phone = $record->phone;
   
           $this->updateMode = true;
       }
   
       public function update()
       {
           $this->validate([
               'selected_id' => 'required|numeric',
               'name' => 'required|min:5',
               'phone' => 'required'
           ]);
   
           if ($this->selected_id) {
               $record = brand::find($this->selected_id);
               $record->update([
                   'name' => $this->name,
                   'phone' => $this->phone
               ]);
   
               $this->resetInput();
               $this->updateMode = false;
           }
   
       }
   
       public function destroy($id)
       {
           if ($id) {
               $record = brand::where('id', $id);
               $record->delete();
           }
       }*/

    public function index()
    {
        //   $brands = brand::all();
        $brands = brand::select('brands.id', 'brands.brand')
            ->where('brands.area', '=', 'herramientas')
            ->get();//echo($brands);
        return view('livewire.brands.brands', compact('brands'));
    }

    public function indexp()
    {
        $brands = brand::select('brands.id', 'brands.brand')
        ->where('brands.area', '=', 'productos')
        ->get();
        return view('livewire.brands.brandp', compact('brands'));
    }


    public function indexf()
    {
        // $brands = brand::all();
        $brands = brand::select('brands.id', 'brands.brand')
            ->where('brands.area', '=', 'combustibles')
            ->get();//echo($brands);
        return view('livewire.brands.brandf', compact('brands'));
    }


    public function indexe()
    {
        $brands = brand::select('brands.id', 'brands.brand')
            ->where('brands.area', '=', 'explosivos')
            ->get();
        return view('livewire.brands.brande', compact('brands'));
    }
    public function create()
    {
        $brands = new brand();
        //     $store=store::pluck('name','id');
        return view('livewire.brands.create', compact('brands'));
    }


    public function createp()
    {
        $brands = new brand();
        //     $store=store::pluck('name','id');
        return view('livewire.brands.createp', compact('brands'));
    }

    public function createf()
    {
        $brands = new brand();
        //     $store=store::pluck('name','id');
        return view('livewire.brands.createf', compact('brands'));
    }

    public function createe()
    {
        $brands = new brand();
        //     $store=store::pluck('name','id');
        return view('livewire.brands.createe', compact('brands'));
    }
    public function store(Request $request)
    {

        $brand = new brand();
        $brand->brand = $request->brand;
        $brand->area = 'herramientas';
        $brand->save();

        //s$brands = brand::create($request->all());
        toastr()->success('Se insertó correctamente!', 'Correcto');
        return redirect()->route('livewire.brands.indext');//->with('mensaje', 'Marca CREADA');
    }


    public function storep(Request $request)
    {
        $brand = new brand();
        $brand->brand = $request->brand;
        $brand->area = 'productos';
        $brand->save();
        toastr()->success('Se insertó correctamente!', 'Correcto');
        return redirect()->route('livewire.brands.indexp');//->with('mensaje', 'Marca CREADA');
    }
    public function storef(Request $request)
    {
        $brand = new brand();
        $brand->brand = $request->brand;
        $brand->area = 'combustibles';
        $brand->save();
        toastr()->success('Se insertó correctamente!', 'Correcto');
        return redirect()->route('livewire.brands.indexf');//->with('mensaje', 'Marca CREADA');
    }

    public function storee(Request $request)
    {
        $brand = new brand();
        $brand->brand = $request->brand;
        $brand->area = 'explosivos';
        $brand->save();
        toastr()->success('Se insertó correctamente!', 'Correcto');
        return redirect()->route('livewire.brands.indexe');//->with('mensaje', 'Marca CREADA');
    }
    public function show($id)
    {
        //registros de 1 mas a detalle
        $brand = brand::find($id);
        return view('livewire.brands.show')->with('brand', $brand);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(brand $brand)
    {
        return view('livewire.brands.edit', compact('brand'));
    }
    public function update(Request $request, brand $brand)
    {//dd($request->id);
        $request->validate(
            [
                'brand' => 'required',
            ]
        );
        $brand->update($request->all());     //redireccionar  y mensaje
        toastr()->success('Se modificó correctamente!', 'Correcto');
        return back();//redirect()->route('livewire.brands.index', $brand);//->with('mensaje', 'EL brand SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(brand $brand)
    {//dd($brand);
        $m = brand::select('articles.id','articles.name')
            ->join('articles', 'brands.id', '=', 'articles.id_brand')
            ->where('brands.id', '=', $brand->id)->first();
//dd($m);
        if (empty($m)) {
            toastr()->success('Se eliminó correctamente!', 'Correcto');
            $brand->delete();
            return back()->with('brand', $brand);//->with('mensaje', 'EL brand SE ELIMINO');
        } else {
            toastr()->warning('No se puede eliminar ya que esta asociada a un artículo!'.' '.$m->name, 'Falló');
            return back();
        }
    }



    public function pdf()
    {
        //return view('livewire.areas.pdf');

        $brands = brand::all();
        $pdf = Pdf::loadView('livewire.brands.pdf', compact('brands'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }
    public function brand1()
    {
        $brands = brand::select('brands.id', 'brand', 'cant_max', 'stores.name', 'brands.description')
            ->join('stores', 'brands.id_almacen', '=', 'stores.id')
            ->where('name', '=', 'mineria')
            ->get();

        return view('livewire.brands.brand1', compact('brands'));
        //  return view('livewire.brands.brand1');
    }


    public function importar(Request $request)
    {
        if (
            $request->hasFile('documentols
    ')
        ) {
            $path = $request->file('documento')->getRealPath();
            $datos = Excel::load($path, function ($reader) {
            })->get();
            if (!empty($datos) && $datos->count()) {
                $datos = $datos->toArray();
                for ($i = 0; $i < count($datos); $i++) {
                    $datosImportar[] = $datos[$i];
                }
            }
            brand::insert($datosImportar);
        }
        return back();
    }











    public function exportar()
    {//Excel $excel, User $export){
        return Excel::download(new brandExport, 'marca.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }
    public function exportarp()
    {//Excel $excel, User $export){
        return Excel::download(new brandExport, 'marca.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }

    public function exportarf()
    {//Excel $excel, User $export){
        return Excel::download(new brandExport, 'marca.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }

    public function exportare()
    {//Excel $excel, User $export){
        return Excel::download(new brandExport, 'marca.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
    }


    public function pdfp()
    {
        //return view('livewire.areas.pdf');

        $brands = brand::all();
        $pdf = Pdf::loadView('livewire.brands.pdf', compact('brands'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showp($id)
    {
        //registros de 1 mas a detalle
        $brand = brand::find($id);
        return view('livewire.brands.show')->with('brand', $brand);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editp(brand $brand)
    {
        return view('livewire.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updatep(Request $request, brand $brand)
    {
        /* $request->validate(
             ['name'=>'required',
             'nit'=>'required',
             'address'=>'required',
             'cell'=>'required',
             'region'=>'required',
             'estatus'=>'required',
          ]);*/
        $brands = brand::findOrFail($request->id);
        $brands->brand = $request->brand;

        $brands->save();

        //  return $articulo;
        $brand->update($request->all());     //redireccionar  y mensaje
        toastr()->success('Se modificó correctamente!', 'Correcto');

        return redirect()->route('livewire.brands.index', $brand);//->with('mensaje', 'EL brand SE MODIFICO');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyp(brand $brand)
    {


        return redirect()->route('livewire.brands.index', $brand);//->with('mensaje', 'EL brand SE ELIMINO');

    }
}

/*
    $m=App\Models\deliveryart::select('devs.id')
    ->join('devs', 'deliveryarts.id', '=', 'devs.id_delivery')
   ->where('deliveryarts.id','=',$tool->id)->first();
  //  SELECT * FROM deliveryarts INNER JOIN devs ON deliveryarts.id = devs.id_delivery;
    if (empty($m)) */

