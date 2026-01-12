<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Cotacao;
use App\Pule;
use App\TipoAposta;

class CotacoesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index()
    {
        $cotacoes = Cotacao::orderBy('id')->get();

    	return view('cotacoes.index', compact('cotacoes'));
    }

    public function edit($id)
    {
        $cotacao = Cotacao::find($id);
        $tiposAposta = TipoAposta::orderBy('nome')->get();

        if (!empty($cotacao)){
            return view('cotacoes.form', compact(['cotacao', 'tiposAposta']));
        } else return back();
    }

    public function create()
    {
        $cotacao = new Cotacao;
        $tiposAposta = TipoAposta::orderBy('nome')->get();

    	return view('cotacoes.form', compact(['cotacao', 'tiposAposta']));
    }

    public function insert(Request $request)
    {
        $this->validate($request,[
            'quantidade_numeros' => 'required',
            'valor_normal' => 'required',
            'aceite_normal' => 'required',
            'valor_especial' => 'required',
            'aceite_especial' => 'required',
            'min_aposta' => 'required',
            'max_aposta' => 'required',
            'tipo_aposta_id' => 'required'
        ]);

        Cotacao::create(request([
                'quantidade_numeros',
                'valor_normal',
                'aceite_normal',
                'valor_especial',
                'aceite_especial',
                'min_aposta',
                'max_aposta',
                'tipo_aposta_id'
            ]));
        return redirect('/cotacoes');
    }

    public function update($id)
    {
        $this->validate(request(),[
            'quantidade_numeros' => 'required',
            'valor_normal' => 'required',
            'aceite_normal' => 'required',
            'valor_especial' => 'required',
            'aceite_especial' => 'required',
            'min_aposta' => 'required',
            'max_aposta' => 'required',
            'tipo_aposta_id' => 'required'
        ]);

        Cotacao::updateOrCreate(
            ['id' => $id],
            request([
                'quantidade_numeros',
                'valor_normal',
                'aceite_normal',
                'valor_especial',
                'aceite_especial',
                'min_aposta',
                'max_aposta',
                'tipo_aposta_id'
            ])
        );
        return back();
    }

    public function delete($id)
    {
        Pule::where("cotacao_id", $id)->delete();
        Cotacao::destroy($id);
        return back();
    }
}
