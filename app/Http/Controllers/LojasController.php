<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Loja;

class LojasController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index()
    {
        $lojas = Loja::orderBy('nome')->get();

    	return view('lojas.index', compact('lojas'));
    }

    public function edit($id)
    {
        $loja = Loja::find($id);

        if (!empty($loja)){
            return view('lojas.form', compact(['loja']));
        } else return back();
    }

    public function create()
    {
        $loja = new Loja;

    	return view('lojas.form', compact(['loja']));
    }

    public function insert(Request $request)
    {
        $dadosLoja = $request->all();
        $this->validate($request,[
            'codigo'=> 'required|max:10',
            'nome'=> 'required|max:60',
            'apelido'=> 'required|max:30'
        ]);

        Loja::create($dadosLoja);
        return redirect('/lojas');
    }

    public function update($id)
    {
        $this->validate(request(),[
            'codigo'=> 'required|max:10',
            'nome'=> 'required|max:60',
            'apelido'=> 'required|max:30'
        ]);

        Loja::updateOrCreate(
            ['id' => $id],
            request([
                'codigo',
                'nome',
                'apelido'
            ])
        );
        return back();
    }

    public function delete($id)
    {
        Loja::destroy($id);
        return back();
    }
}
