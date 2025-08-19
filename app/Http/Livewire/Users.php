<?php

namespace App\Http\Livewire;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Barryvdh\DomPDF\Facade\Pdf;


class Users extends Component
{      private $user;

    public function __construct(user $user)
    {
        $this->user = $user;
    }
    
    public function import()
    {
        return $this->user->import(new UsersImport, 'usuarios.xlsx');
    }
    public function pdf(){
        $users = user::all();
        $pdf=Pdf::loadView('livewire.users.pdf',compact('users'));
        return $pdf->stream();
        //return $pdf->download('invoice.pdf');
        }
    public function exportar(){//Excel $excel, User $export){
        return Excel::download(new UsersExport, 'users.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
}

    //use WithPagination;
    // protected $paginationTheme ="bootstrap";
    public function index()
    {
        $users = user::all();
        $roles = Role::all()->pluck('name', 'id');

        return view('livewire.users.users', compact('users','roles'));
    }


    public function create()
    {
        $user = new user();
        $roles = Role::all();
        //    $store=store::pluck('name','id');
        return view('livewire.users.create', compact('user', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //    $user->roles()->sync( $request->$user);
        $users = new user();

        $users->ci = $request->ci;
        $users->name = $request->name;
        $users->surname = $request->surname;
        $users->cargo = $request->cargo;
        $users->address = $request->address;
        $users->contacts = $request->contacts;
        $users->password = Hash::make($request->password);

        $roles = $request->input('roles', []);
        $users->syncRoles($roles);

        $users->save();
        // return $users;  
        toastr()->success('El usuario se insertó correctamente!', 'Correcto');
        return redirect()->route('livewire.users.index', $users);//->with('mensaje', 'EL USUARIO SE CREO');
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
        $user = user::find($id);
        $user->load('roles');
        return view('livewire.users.show')->with('user');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(user $user)
    {   // $roles=Role::all();//pluck('name','id');
        // return view('livewire.users.create',compact('user','store'));
        $roles = Role::all()->pluck('name', 'id');
        //   $user->load('roles');
        return view('livewire.users.edit', compact('user', 'roles'));
    }

    /**php artisan jetstrap:swap livewire
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, user $user)
    {
        $request->validate(
            [
                'ci' => 'required',
                'name' => 'required',
                'surname' => 'required',
                'cargo' => 'required',
                'address' => 'required',
                'contacts' => 'required',
                'password' => Hash::make('required'),

            ]
        );
        $user->update($request->all());
        $roles = $request->input('roles', []);
        $user->syncRoles($roles);
        // return $roles;
        //redireccionar  y mensaje
        toastr()->success('El usuario se modificó correctamente!', 'Correcto');
        return redirect()->route('livewire.users.index', $user);//->with('mensaje', 'EL USUARIO SE MODIFICO');


    }

    //  dd($user);

    //return redirect()->route('livewire.users.index',$users)->with('info','se asigno nuevo rol');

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
   
     $user->update($request->all());     //redireccionar  y mensaje
     return redirect()->route('livewire.users.index',$user)->with('mensaje','EL user SE MODIFICO');
    */

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(user $user)
    {
        $user->delete();
        toastr()->success('El usuario se eliminó correctamente!', 'Correcto');
        return redirect()->route('livewire.users.index', $user);//->with('mensaje', 'EL user SE ELIMINO');

    }

}
