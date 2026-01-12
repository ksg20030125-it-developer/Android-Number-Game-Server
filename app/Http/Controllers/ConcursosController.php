<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Concurso;
use App\Pule;
use App\TipoAposta;

class ConcursosController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);
    }

    public function index()
    {
        $concursos = Concurso::orderBy('numero_identificacao', 'desc')->get();

    	return view('concursos.index', compact('concursos'));
    }

    public function edit($id)
    {
        $concurso = Concurso::find($id);
        $tiposAposta = TipoAposta::orderBy('nome')->get();

        if (!empty($concurso)){
            return view('concursos.form', compact(['concurso', 'tiposAposta']));
        } else return back();
    }

    public function create()
    {
        $concurso = new Concurso;
        $tiposAposta = TipoAposta::orderBy('nome')->get();

    	return view('concursos.form', compact(['concurso', 'tiposAposta']));
    }

    public function insert(Request $request)
    {
        $dadosConcurso = $request->all();
        $this->validate($request,[
            'numero_identificacao' =>'required',
            'data_fim' =>'required',
            'status' =>'required',
            'tipo_aposta_id' =>'required'
        ]);

        $tipoAposta = TipoAposta::find($dadosConcurso['tipo_aposta_id']);

        $arr = array();
        $dias = array(
            0 => "Domingo",
            1 => "Segunda-feira",
            2 => "Terça-feira",
            3 => "Quarta-feira",
            4 => "Quinta-feira",
            5 => "Sexta-feira",
            6 => "Sábado"
        );
        if ($tipoAposta->domingo) $arr[0] = $dias[0];
        if ($tipoAposta->segunda) $arr[1] = $dias[1];
        if ($tipoAposta->terca) $arr[2] = $dias[2];
        if ($tipoAposta->quarta) $arr[3] = $dias[3];
        if ($tipoAposta->quinta) $arr[4] = $dias[4];
        if ($tipoAposta->sexta) $arr[5] = $dias[5];
        if ($tipoAposta->sabado) $arr[6] = $dias[6];

        $dataFim =  date('d/m/Y', strtotime($dadosConcurso['data_fim']));
        $diaData = date('w', strtotime($dadosConcurso['data_fim']));
        if (!in_array($diaData, array_keys($arr))){
            alert()->warning("O tipo de aposta <b>$tipoAposta->nome</b> somente aceita dias de <b>".implode(', ', array_intersect_key($dias, $arr))."</b>. <br><br> $dataFim é $dias[$diaData].", 'Ops!')->html()->persistent('Entendi');
            return back();
        }

        Concurso::create($dadosConcurso);
        return redirect('/concursos');
    }

    public function update(Request $request, $id)
    {
        $this->validate(request(),[
            'numero_identificacao' =>'required',
            'data_fim' =>'required',
            'status' =>'required',
            'tipo_aposta_id' =>'required'
        ]);

        $dadosConcurso = $request->all();
        $tipoAposta = TipoAposta::find($dadosConcurso['tipo_aposta_id']);

        $arr = array();
        $dias = array(
            0 => "Domingo",
            1 => "Segunda-feira",
            2 => "Terça-feira",
            3 => "Quarta-feira",
            4 => "Quinta-feira",
            5 => "Sexta-feira",
            6 => "Sábado"
        );
        if ($tipoAposta->domingo) $arr[0] = $dias[0];
        if ($tipoAposta->segunda) $arr[1] = $dias[1];
        if ($tipoAposta->terca) $arr[2] = $dias[2];
        if ($tipoAposta->quarta) $arr[3] = $dias[3];
        if ($tipoAposta->quinta) $arr[4] = $dias[4];
        if ($tipoAposta->sexta) $arr[5] = $dias[5];
        if ($tipoAposta->sabado) $arr[6] = $dias[6];

        $dataFim =  date('d/m/Y', strtotime($dadosConcurso['data_fim']));
        $diaData = date('w', strtotime($dadosConcurso['data_fim']));
        if (!in_array($diaData, array_keys($arr))){
            alert()->warning("O tipo de aposta <b>$tipoAposta->nome</b> somente aceita dias de <b>".implode(', ', array_intersect_key($dias, $arr))."</b>. <br><br> $dataFim é $dias[$diaData].", 'Ops!')->html()->persistent('Entendi');
            return back();
        }

        Concurso::updateOrCreate(
            ['id' => $id],
            request([
                'numero_identificacao',
                'data_fim',
                'status',
                'tipo_aposta_id'
            ])
        );
        return back();
    }

    public function delete($id)
    {
        Pule::where("concurso_id", $id)->delete();
        Concurso::destroy($id);
        return back();
    }
}
