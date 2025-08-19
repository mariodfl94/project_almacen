<?php

namespace App\Http\Livewire;

use App\Models\category;
use Illuminate\Http\Request;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\categoryExport;
use App\Imports\categoriessImport;
use Barryvdh\DomPDF\Facade\Pdf;
class Categories extends Component
{
  public function index()
  {
    $categories = category::select('categories.id', 'categories.categories')
        ->where('categories.area', '=', 'herramientas')
        ->get();
    return view('livewire.categories.categories', compact('categories'));
  }

  public function indexp()
  {
    $categories = category::select('categories.id', 'categories.categories')
        ->where('categories.area', '=', 'productos')
        ->get();
    return view('livewire.categories.categoriesp', compact('categories'));
  }

  public function indexf()
  {
    $categories = category::select('categories.id', 'categories.categories')
        ->where('categories.area', '=', 'combustibles')
        ->get();
    return view('livewire.categories.categoriesf', compact('categories'));
  }

  public function indexe()
  {
    $categories = category::select('categories.id', 'categories.categories')
        ->where('categories.area', '=', 'explosivos')
        ->get();
    return view('livewire.categories.categoriese', compact('categories'));
  }

  public function exportar()
  {//Excel $excel, categories $export){
    return Excel::download(new categoryExport, 'categorias.xlsx');
    // return $excel::download($export, 'usuarios.xlsx');
  }
  public function pdf()
  {
    $categories = category::select('categories.id', 'categories.categories')
        ->where('categories.area', '=', 'productos')
        ->get();
    $pdf=Pdf::loadView('livewire.categories.pdf',compact('categories'));
    return $pdf->stream();
    //return $pdf->download('invoice.pdf');
 
  }
  public function create()
  {
    $categories = new category();
    //     $store=store::pluck('name','id');
    return view('livewire.categories.create', compact('categories'));
  }
  public function createp()
  {
    $categories = new category();
    //     $store=store::pluck('name','id');
    return view('livewire.categories.create', compact('categories'));
  }

  public function createf()
  {
    $categories = new category();
    //     $store=store::pluck('name','id');
    return view('livewire.categories.create', compact('categories'));
  }

  public function createe()
  {
    $categories = new category();
    //     $store=store::pluck('name','id');
    return view('livewire.categories.create', compact('categories'));
  }
  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {

    $categories = new category();
        $categories->categories = $request->categories;
        $categories->area = 'herramientas';
        $categories->save();
    toastr()->success('la Categoria se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.categories.index', $categories);//->with('mensaje', 'Categoria creada');
  }

  public function storep(Request $request)
  {
    $categories = new category();
        $categories->categories = $request->categories;
        $categories->area = 'productos';
        $categories->save();
    toastr()->success('la Categoria se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.categories.indexp', $categories);//->with('mensaje', 'Categoria creada');
  }

  public function storef(Request $request)
  {
    $categories = new category();
        $categories->categories = $request->categories;
        $categories->area = 'combustibles';
        $categories->save();
    toastr()->success('la Categoria se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.categories.indexf', $categories);//->with('mensaje', 'Categoria creada');
  }

  public function storee(Request $request)
  {
    $categories = new category();
        $categories->categories = $request->categories;
        $categories->area = 'explosivos';
        $categories->save();
    toastr()->success('la Categoria se insertó correctamente!', 'Correcto');
    return redirect()->route('livewire.categories.indexe', $categories);//->with('mensaje', 'Categoria creada');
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
    $category = category::find($id);
    return view('livewire.categories.show')->with('category', $category);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit(category $category)
  {
    return view('livewire.categories.edit', compact('category'));
  }
  public function update(Request $request, category $category)
  {
    $request->validate(
      [
          'categories' => 'required',
      ]
  );
  $category->update($request->all());     //redireccionar  y mensaje
  toastr()->success('Se modificó correctamente!', 'Correcto');
  return back();//redirect()->route('livewire.brands.index', $brand);//->with('mensaje', 'EL brand SE MODIFICO');
}

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy(category $category)
  {
   // $category->delete();
   // toastr()->success('la Categoria se eliminó correctamente!', 'Correcto');
   // return redirect()->route('livewire.categories.index', $category);//->with('mensaje', 'EL category SE ELIMINO');

    $m = category::select('articles.id','articles.name')
    ->join('articles', 'categories.id', '=', 'articles.id_category')
    ->where('categories.id', '=', $category->id)->first();
//dd($m);
if (empty($m)) {
    toastr()->success('Se eliminó correctamente!', 'Correcto');
    $category->delete();
    return back()->with('category', $category);;//->with('mensaje', 'EL category SE ELIMINO');
} else {
    toastr()->warning('No se puede eliminar ya que esta asociada a un artículo!'.' '.$m->name, 'Falló');
    return back()->with('category', $category);;
}
  }




  public function category1()
  {
    $categories = category::select('categories.id', 'category', 'cant_max', 'stores.name', 'categories.description')
      ->join('stores', 'categories.id_almacen', '=', 'stores.id')
      ->where('name', '=', 'mineria')
      ->get();

    return view('livewire.categories.category1', compact('categories'));
    //  return view('livewire.categories.category1');
  }









 

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
 
  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function showp($id)
  {
    //registros de 1 mas a detalle
    $category = category::find($id);
    return view('livewire.categories.show')->with('category', $category);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function editp(category $category)
  {
    return view('livewire.categories.edit', compact('category'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function updatep(Request $request, category $category)
  {
    /* $request->validate(
         ['name'=>'required',
         'nit'=>'required',
         'address'=>'required',
         'cell'=>'required',
         'region'=>'required',
         'estatus'=>'required',
      ]);*/
    $categories = category::findOrFail($request->id);
    $categories->name = $request->name;
    $categories->nit = $request->nit;
    $categories->address = $request->address;
    $categories->cell = $request->cell;
    $categories->region = $request->region;
    $categories->estatus = $request->estatus;

    $categories->save();

    //  return $articulo;
    $category->update($request->all());     //redireccionar  y mensaje
    toastr()->success('la Categoria se modificó correctamente!', 'Correcto');
    return redirect()->route('livewire.categories.index', $category);//->with('mensaje', 'EL category SE MODIFICO');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroyp(category $category)
  {
    $category->delete();
    toastr()->success('la Categoria se eliminó correctamente!', 'Correcto');
    return redirect()->route('livewire.categories.index', $category);//->with('mensaje', 'EL category SE ELIMINO');

  }
}
