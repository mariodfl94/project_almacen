<?php

namespace App\Http\Livewire;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\articleExport;
use App\Imports\articlesImport;
use Illuminate\Http\Request;
use Livewire\Component;
use App\Models\article;
use App\Models\tool;
use App\Models\User;
class Articles extends Component
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function exportar(){//Excel $excel, User $export){
        return Excel::download(new articleExport, 'articles.xlsx');
        // return $excel::download($export, 'usuarios.xlsx');
}
    public function toold()
    {
        $tools = tool::select('*')
            ->join('articles', 'tools.id_article', '=', 'articles.id')
            ->join('deliveryarts', 'articles.id', '=', 'deliveryarts.id_article')
            ->join('users', 'deliveryarts.id_user', '=', 'users.id')
            //    ->where('tools.codigo', '=', 'mineria')
            ->get();
        //dd($tools);
        $user=user::pluck('name','id');
        $article=article::pluck('name','id');
      //  return view('livewire.deliveryarts.deliveryarts',compact('deliveryarts','user','article'));
        return view('livewire.deliveryarts.deliveryarts', compact('tools','user','article'));
        //  return view('livewire.tools.tool1');
    }




    public function index()
    {
        $articles = article::all();
        return view('livewire.articles.articles', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}