<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\TipoAposta;

class TiposApostaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index()
    {
        $tiposAposta = TipoAposta::orderBy('nome')->get();

    	return view('tiposAposta.index', compact('tiposAposta'));
    }

    public function edit($id)
    {
        $tipoAposta = TipoAposta::find($id);

        if (!empty($tipoAposta)){
            return view('tiposAposta.form', compact(['tipoAposta']));
        } else return back();
    }

    public function create()
    {
        $tipoAposta = new TipoAposta;

    	return view('tiposAposta.form', compact(['tipoAposta']));
    }

    public function insert(Request $request)
    {
        $dadosTipoAposta = $request->all();
        $this->validate($request,[
            'nome'=> 'required|max:40',
            'abreviacao'=> 'required|max:5',
            'encerramento'=> 'required',
            'apuracao'=> 'required',
            'domingo',
            'segunda',
            'terca',
            'quarta',
            'quinta',
            'sexta',
            'sabado'
        ]);

        TipoAposta::create($dadosTipoAposta);
        return redirect('/tiposAposta');
    }

    public function update($id)
    {
        $this->validate(request(),[
            'nome'=> 'required|max:40',
            'abreviacao'=> 'required|max:5',
            'encerramento'=> 'required',
            'apuracao'=> 'required',
            'domingo',
            'segunda',
            'terca',
            'quarta',
            'quinta',
            'sexta',
            'sabado'
        ]);

        TipoAposta::updateOrCreate(
            ['id' => $id],
            request([
                'nome',
                'abreviacao',
                'encerramento',
                'apuracao',
                'domingo',
                'segunda',
                'terca',
                'quarta',
                'quinta',
                'sexta',
                'sabado'
            ])
        );
        return back();
    }

    public function delete($id)
    {
        TipoAposta::destroy($id);
        return back();
    }
}
