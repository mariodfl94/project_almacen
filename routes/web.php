<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Areas;

use App\Http\Livewire\Brands;
use App\Http\Livewire\Brandsts;
use App\Http\Livewire\Brandsps;
use App\Http\Livewire\Categories;
use App\Http\Livewire\Categoriests;
use App\Http\Livewire\Categoriesps;
use App\Http\Livewire\Devs;

use App\Http\Livewire\Deliveryarts;
use App\Http\Livewire\Providers;
use App\Http\Livewire\Dumpdrunks;
use App\Http\Livewire\Exits;
use App\Http\Livewire\Drivers;
use App\Http\Livewire\Entrancearts;
use App\Http\Livewire\Entries;
use App\Http\Livewire\Minerals;
use App\Http\Livewire\Shoppings;
use App\Http\Livewire\States;
use App\Http\Livewire\Tools;
use App\Http\Livewire\Users;
use App\Http\Livewire\Returns;
use App\Http\Livewire\RestrictDeliveries;
use App\Http\Livewire\RestrictEntrances;

use App\Http\Livewire\Deliverypuls;
use App\Http\Livewire\ExpanseC;
use App\Http\Livewire\ExpanseE;
use App\Http\Livewire\Explosives;
use App\Http\Livewire\Fuels;
use App\Http\Livewire\Products;
use App\Http\Livewire\Workers;

use App\Http\Livewire\Articles;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
//solo vista
//Route::get('area', [App\Http\Livewire\Areas\area::class, 'area'])->name('area');

//Route::view('area','livewire.area.areas');
/*
Route::get('/area', function(){
    return view('area');
  });*/
//sw uno solo  Route::get('getarea', [Area::class,'index'])->names('livewire.area.index');

//ALMSCEN
// Route::resource('areas', Areas::class)->names('livewire.areas');
Route::view('what', 'what');
Route::view('home', 'layout.home');
Route::view('contact', 'contact');
Route::view('mission', 'mission');
Route::view('organ', 'organ');
//return
Route::post('explosivess', [Deliveryarts::class, 'storee'])->name('livewire.deliveryarts.storee');

// la name funciona para oclocar los restricciones livewire.areas
//Route::resource('areas', Areas::class)->middleware('can:livewire.areas')->names('livewire.areas');

Route::resource('areas', Areas::class)->names('livewire.areas');//->middleware('can:livewire.providers.index')->names('livewire.providers');


//Route::get('areas1c',[AreasController::class,'areas'])->names('livewire.areas.area1.area1');
//Route::get('areasmin', [Areas::class,'area1'])->names('livewire.areas.areas1');
Route::get('areasmin', [Areas::class, 'indexc'])->name('livewire.areas.aream');
Route::get('areaspul', [Areas::class, 'indexp'])->name('livewire.areas.areap');
Route::get('areasher', [Areas::class, 'indext'])->name('livewire.areas.areat');
//brands store
Route::post('storet', [Areas::class, 'storet'])->name('livewire.areas.storet');
Route::post('storep', [Areas::class, 'storep'])->name('livewire.areas.storep');
Route::post('storem', [Areas::class, 'storem'])->name('livewire.areas.storem');

Route::get('storet/create', [Areas::class, 'createt'])->name('livewire.areas.createt');
Route::get('storep/create', [Areas::class, 'createp'])->name('livewire.areas.createp');
Route::get('storem/create', [Areas::class, 'createm'])->name('livewire.areas.createm');

//6679643 citoria  987654321 almacenero
//6679642 pamela 987654321 admin

Route::resource('providers', Providers::class)->names('livewire.providers');//->middleware('can:livewire.providers.index')->names('livewire.providers');

Route::resource('drivers', Drivers::class)->names('livewire.drivers');

Route::resource('returns', Returns::class)->names('livewire.returnes');

Route::resource('dumpdrunks', Dumpdrunks::class)->names('livewire.dumpdrunks');

Route::resource('exits', Exits::class)->names('livewire.exits');

Route::resource('tools', Tools::class)->names('livewire.tools');


Route::resource('states', States::class)->names('livewire.states');


Route::resource('categories', Categories::class)->names('livewire.categories');
Route::resource('categoriests', Categoriests::class)->names('livewire.categoriests');
Route::resource('categoriesps', Categoriesps::class)->names('livewire.categoriesps');


Route::resource('brands', Brands::class)->names('livewire.brands');
Route::resource('brandsts', Brandsts::class)->names('livewire.brandsts');
Route::resource('brandsps', Brandsps::class)->names('livewire.brandsps');


Route::resource('minerals', Minerals::class)->names('livewire.minerals');


Route::resource('entries', Entries::class)->names('livewire.entries');

//drhitofad
//Route::resource('shoppings', Shoppings::class)->middleware('can:livewire.providers.index')->names('livewire.shoppings');
Route::resource('shoppings', Shoppings::class)->names('livewire.shoppings');


Route::resource('entrancearts', entrancearts::class)->names('livewire.entrancearts');

Route::resource('restrictentrance', RestrictEntrances::class)->names('livewire.restrictentrances');

Route::resource('restrictdeliveries', RestrictDeliveries::class)->names('livewire.restrictdeliveries');


Route::resource('deliveryarts', deliveryarts::class)->names('livewire.deliveryarts');

Route::resource('devs', Devs::class)->names('livewire.devs');
Route::post('storev/{id}',[Devs::class, 'store'])->name('livewire.deliveryarts.devst');// 'EditlinkController@store');

//demanda de entregas
Route::get('demanda', [Deliveryarts::class, 'demanda'])->name('livewire.deliveryarts.demanda');

//ppm
Route::get('ppm', [Shoppings::class, 'indexppm'])->name('livewire.shoppings.ppm');



//demanda de entregas
//Route::get('devs', [Deliveryarts::class, 'dev'])->name('livewire.deliveryarts.dev');



//deliveryarts get index
Route::get('toold', [Deliveryarts::class, 'toold'])->name('livewire.deliveryarts.toold');
Route::get('productd', [Deliveryarts::class, 'productd'])->name('livewire.deliveryarts.productd');
Route::get('fuelsd', [Deliveryarts::class, 'fuelsd'])->name('livewire.deliveryarts.fuelsd');
Route::get('explosivesd', [Deliveryarts::class, 'explosivesd'])->name('livewire.deliveryarts.explosivesd');

//entrancearts get index
Route::get('toole', [entrancearts::class, 'index'])->name('livewire.entrancearts.toole');
Route::get('producte', [entrancearts::class, 'indexp'])->name('livewire.entrancearts.producte');
Route::get('fuelse', [entrancearts::class, 'indexf'])->name('livewire.entrancearts.fuelse');
Route::get('explosivese', [entrancearts::class, 'indexe'])->name('livewire.entrancearts.explosivese');

//brands get index
Route::get('btool', [brands::class, 'index'])->name('livewire.brands.indext');
Route::get('bproduct', [brands::class, 'indexp'])->name('livewire.brands.indexp');
Route::get('bfuels', [brands::class, 'indexf'])->name('livewire.brands.indexf');
Route::get('bexplosives', [brands::class, 'indexe'])->name('livewire.brands.indexe');

//categories get index
Route::get('ctool', [categories::class, 'index'])->name('livewire.categories.indext');
Route::get('cbproduct', [categories::class, 'indexp'])->name('livewire.categories.indexp');
Route::get('cfuels', [categories::class, 'indexf'])->name('livewire.categories.indexf');
Route::get('cexplosives', [categories::class, 'indexe'])->name('livewire.categories.indexe');


//deliveryarts create
Route::get('toold/create', [Deliveryarts::class, 'create'])->name('livewire.deliveryarts.create');
Route::get('productd/create', [Deliveryarts::class, 'createp'])->name('livewire.deliveryarts.createp');
Route::get('fuelsd/create', [Deliveryarts::class, 'createf'])->name('livewire.deliveryarts.createf');
Route::get('explosivesd/create', [Deliveryarts::class, 'createe'])->name('livewire.deliveryarts.createe');

//brands create
Route::get('brands/create', [brands::class, 'create'])->name('livewire.brands.create');
Route::get('brandp/create', [brands::class, 'createp'])->name('livewire.brands.createp');
Route::get('brandf/create', [brands::class, 'createf'])->name('livewire.brands.createf');
Route::get('brande/create', [brands::class, 'createe'])->name('livewire.brands.createe');

//categories create
Route::get('categories/create', [categories::class, 'create'])->name('livewire.categories.create');
Route::get('categoriesp/create', [categories::class, 'createp'])->name('livewire.categories.createp');
Route::get('categoriesf/create', [categories::class, 'createf'])->name('livewire.categories.createf');
Route::get('categoriese/create', [categories::class, 'createe'])->name('livewire.categories.createe');


//entrancearts create
Route::get('toole/create', [entrancearts::class, 'create'])->name('livewire.entrancearts.create');
Route::get('producte/create', [entrancearts::class, 'createp'])->name('livewire.entrancearts.createp');
Route::get('fuelcreate', [entrancearts::class, 'createf'])->name('livewire.entrancearts.createf');
Route::get('explosivese/create', [entrancearts::class, 'createe'])->name('livewire.entrancearts.createe');

//deliveryarts store
Route::post('toolss', [Deliveryarts::class, 'store'])->name('livewire.deliveryarts.store');
Route::post('productss', [Deliveryarts::class, 'storep'])->name('livewire.deliveryarts.storep');
Route::post('fuelss', [Deliveryarts::class, 'storef'])->name('livewire.deliveryarts.storef');
Route::post('explosivess', [Deliveryarts::class, 'storee'])->name('livewire.deliveryarts.storee');

//brands store
Route::post('toolsb', [brands::class, 'store'])->name('livewire.brands.store');
Route::post('productsb', [brands::class, 'storep'])->name('livewire.brands.storep');
Route::post('fuelsb', [brands::class, 'storef'])->name('livewire.brands.storef');
Route::post('explosivesb', [brands::class, 'storee'])->name('livewire.brands.storee');

//categories store
Route::post('catt', [categories::class, 'store'])->name('livewire.categories.store');
Route::post('catp', [categories::class, 'storep'])->name('livewire.categories.storep');
Route::post('catf', [categories::class, 'storef'])->name('livewire.categories.storef');
Route::post('cate', [categories::class, 'storee'])->name('livewire.categories.storee');

//devoluciones store
Route::post('devss', [deliveryarts::class, 'storedev'])->name('livewire.deliveryarts.storedev');



//entranceqarts
Route::post('toolse', [entrancearts::class, 'store'])->name('livewire.entrancearts.store');
Route::post('productse', [entrancearts::class, 'storep'])->name('livewire.entrancearts.storep');
Route::post('fuelse', [entrancearts::class, 'storef'])->name('livewire.entrancearts.storef');
Route::post('explosivese', [entrancearts::class, 'storee'])->name('livewire.entrancearts.storee');



Route::resource('deliverypuls', deliverypuls::class)->names('livewire.deliverypuls');


Route::resource('users', users::class)->names('livewire.users');


Route::resource('workers', Workers::class)->names('livewire.workers');



Route::resource('explosives', Explosives::class)->names('livewire.explosives');


Route::resource('fuels', Fuels::class)->names('livewire.fuels');


Route::resource('expansec', ExpanseC::class)->names('livewire.expansec');


Route::resource('expansee', ExpanseE::class)->names('livewire.expansee');



Route::resource('debtors', Workers::class)->names('livewire.workers');




Route::resource('products', Products::class)->names('livewire.products');
//expire de entregas
Route::get('expire', [Products::class, 'expire'])->name('livewire.products.expire');



//IMPORTAR EXCEL
Route::post('uimport', [users::class, 'import'])->name('livewire.users.import');

Route::post('bimport', [brands::class, 'importar'])->name('livewire.brands.importar');
Route::post('bpimport', [brands::class, 'importarp'])->name('livewire.brands.importarp');
Route::post('bfimport', [brands::class, 'importarf'])->name('livewire.brands.importarf');
Route::post('beimport', [brands::class, 'importare'])->name('livewire.brands.importare');

Route::get('cimport', [categories::class,"importar"])->name('livewire.categories.import');

Route::get('dimport', [deliveryarts::class,"importar"])->name('livewire.deliveryarts.import');

Route::get('drimport', [drivers::class,"importar"])->name('livewire.drivers.import');

Route::get('duimport', [dumpdrunks::class,"importar"])->name('livewire.dumpdrunks.import');

Route::get('eimport', [entries::class,"importar"])->name('livewire.entries.import');

Route::get('eximport', [exits::class,"importar"])->name('livewire.exits.import');

Route::get('expimport', [explosives::class,"importar"])->name('livewire.explosives.import');

Route::get('fimport', [fuels::class,"importar"])->name('livewire.fuels.import');

Route::get('mimport', [minerals::class,"importar"])->name('livewire.minerals.import');

Route::get('pimport', [products::class,"importar"])->name('livewire.products.import');

Route::get('primport', [providers::class,"importar"])->name('livewire.providers.import');

Route::post('shimport', [shoppings::class,"importar"])->name('livewire.shoppings.import');

Route::get('timport', [tools::class,"importar"])->name('livewire.tools.import');
//EXPORTAR EXCEL

//usuarios
//Route::get('users/export', [users::class,'exportar'])->name('livewire.users.export');//'HomeController@export');​

Route::get('reexport', [returns::class,"exportar"])->name('livewire.returnes.export');

Route::get('uexport', [users::class,"exportar"])->name('livewire.users.export');

Route::get('devexport', [devs::class,"exportar"])->name('livewire.devs.export');

Route::get('arexport', [articles::class,"exportar"])->name('livewire.articles.export');

Route::get('bexport', [brands::class,"exportar"])->name('livewire.brands.export');

Route::get('cexport', [categories::class,"exportar"])->name('livewire.categories.export');

Route::get('dtexport', [deliveryarts::class,"exportar"])->name('livewire.deliveryarts.exporttool');
Route::get('dprexport', [deliveryarts::class,"exportarproductd"])->name('livewire.deliveryarts.exportproduct');
Route::get('dexexport', [deliveryarts::class,"exportarexplosivesd"])->name('livewire.deliveryarts.exportexplosives');
Route::get('dfuexport', [deliveryarts::class,"exportarfueld"])->name('livewire.deliveryarts.exportfueld');

Route::get('bpexport', [brands::class,"exportarp"])->name('livewire.brands.exportarp');
Route::get('bfexport', [brands::class,"exportarf"])->name('livewire.brands.exportarf');
Route::get('beexport', [brands::class,"exportare"])->name('livewire.brands.exportare');



Route::get('drexport', [drivers::class,"exportar"])->name('livewire.drivers.export');

Route::get('duexport', [dumpdrunks::class,"exportar"])->name('livewire.dumpdrunks.export');

Route::get('eexport', [entries::class,"exportar"])->name('livewire.entries.export');

Route::get('exexport', [exits::class,"exportar"])->name('livewire.exits.export');

Route::get('explexport', [explosives::class,"exportar"])->name('livewire.explosives.export');

Route::get('exeexport', [entrancearts::class,"exportarexplosivesd"])->name('livewire.entrancearts.exportex');

Route::get('enfxport', [entrancearts::class,"exportarfueld"])->name('livewire.entrancearts.exportfu');

Route::get('extexport', [entrancearts::class,"exportartoold"])->name('livewire.entrancearts.exportto');

Route::get('expexport', [entrancearts::class,"exportarproductd"])->name('livewire.entrancearts.exportpr');


Route::get('fexport', [fuels::class,"exportar"])->name('livewire.fuels.export');

Route::get('mexport', [minerals::class,"exportar"])->name('livewire.minerals.export');

Route::get('pexport', [products::class,"exportar"])->name('livewire.products.export');

Route::get('prexport', [providers::class,"exportar"])->name('livewire.providers.export');

Route::get('shexport', [shoppings::class,"exportar"])->name('livewire.shoppings.export');

Route::get('texport', [tools::class,"exportar"])->name('livewire.tools.export');


//reportes pdf
Route::view('report', 'livewire.reportes.index');

Route::get('pdfdelivery',[deliveryarts::class, 'pdfdeliveryarts'])->name('livewire.deliveryarts.pdfdelivery');// 'EditlinkController@store');

Route::get('pdfreturn',[returns::class, 'pdf'])->name('livewire.returnes.pdf');// 'EditlinkController@store');

Route::get('viewshopping',[shoppings::class, 'view_shoppings'])->name('livewire.shoppings.view_shoppings');// 'EditlinkController@store');



Route::get('devpdf', [devs::class,"pdf"])->name('livewire.devs.pdf');

// para solo get Route::get('area3',[Areas3::class,'areas3'])->names('livewire.areas.area3');

Route::get('areaspdf', [Areas::class, 'pdf'])->name('livewire.areas.pdf');

Route::get('deliveryartspdf', [Deliveryarts::class, 'pdftools'])->name('livewire.deliveryarts.pdftools');

Route::get('fuelsdpdf', [Deliveryarts::class, 'pdffuels'])->name('livewire.deliveryarts.pdffuelsd');

Route::get('productsdpdf', [Deliveryarts::class, 'pdfproductd'])->name('livewire.deliveryarts.pdfproductd');

Route::get('explosivesdpdf', [Deliveryarts::class, 'pdfexplosivesd'])->name('livewire.deliveryarts.pdfexplosivesd');

Route::get('entranceartspdf', [entrancearts::class, 'pdftoole'])->name('livewire.entrancearts.pdftoole');

Route::get('fuelsepdf', [entrancearts::class, 'pdffuels'])->name('livewire.entrancearts.pdffuelsd');

Route::get('productsepdf', [entrancearts::class, 'pdfproducte'])->name('livewire.entrancearts.pdfproducte');

Route::get('explosivesepdf', [entrancearts::class, 'pdfexplosives'])->name('livewire.entrancearts.pdfexplosivesd');



Route::get('explosivespdf', [Explosives::class, 'pdf'])->name('livewire.explosives.pdf');

Route::get('fuelspdf', [Fuels::class, 'pdf'])->name('livewire.fuels.pdf');

Route::get('mineralpdf', [minerals::class, 'pdf'])->name('livewire.minerals.pdf');

//Route::get('deliverypulspdf', [Deliverypuls::class, 'pdf'])->name('livewire.deliverypuls.pdf');

Route::get('driverspdf', [Drivers::class, 'pdf'])->name('livewire.drivers.pdf');

Route::get('dumpdrunkpdf', [Dumpdrunks::class, 'pdf'])->name('livewire.dumpdrunks.pdf');

//Route::get('entranceartspdf', [Entrancearts::class, 'pdf'])->name('livewire.entrancearts.pdf');

Route::get('entriespdf', [Entries::class, 'pdf'])->name('livewire.entries.pdf');

Route::get('exitspdf', [Exits::class, 'pdf'])->name('livewire.exits.pdf');

Route::get('productspdf', [Products::class, 'pdf'])->name('livewire.products.pdf');

Route::get('providerspdf', [Providers::class, 'pdf'])->name('livewire.providers.pdf');

Route::get('shoppingspdf', [Shoppings::class, 'pdf'])->name('livewire.shoppings.pdf');

Route::get('toolspdf', [Tools::class, 'pdf'])->name('livewire.tools.pdf');

Route::get('userspdf', [users::class, 'pdf'])->name('livewire.users.pdf');

Route::get('brandspdf', [brands::class, 'pdf'])->name('livewire.brands.pdf');

Route::get('categoriespdf', [categories::class, 'pdf'])->name('livewire.categories.pdf');

//pdf expire
Route::get('expirepdf', [Products::class, 'expirepdf'])->name('livewire.products.expirepdf');

//pdf demanda
Route::get('demandapdf', [Deliveryarts::class, 'pdfdemanda'])->name('livewire.deliveryarts.pdfdemanda');

//pdf demanda
Route::get('devs/pdf', [Deliveryarts::class, 'devpdf'])->name('livewire.deliveryarts.devpdf');
