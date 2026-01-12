<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Pule;
use App\Concurso;
use App\Cotacao;
use App\Terminal;
use App\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PulesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index()
    {
        //$pules = Pule::orderBy('created_at', 'desc')->get();
        $dt_inicial = date("mm/dd/yyyy");
        $dt_fim = date("mm/dd/yyyy");
        
        if(Auth::user()->super == "S")
            $terminais = Terminal::orderBy('created_at', 'desc')->get();
        else {
            $usuariosIds = Usuario::where('manager_id', Auth::user()->id)->pluck('id')->toArray();
            $terminais = Terminal::whereIn('usuario_id', $usuariosIds)->orderBy('created_at', 'desc')->get();
        }
        $codigo = "";
        $terminal_id = "";
        $pules = [];

    	return view('pules.index', compact('dt_inicial', 'dt_fim', 'terminais', 'codigo', 'terminal_id', 'pules')); 
    }

    public function list(Request $request)
    {
        $dt_inicial = $request->dt_inicial;
        $dt_fim = $request->dt_fim;
        if(Auth::user()->super == "S")
            $terminais = Terminal::orderBy('created_at', 'desc')->get();
        else {
            $usuariosIds = Usuario::where('manager_id', Auth::user()->id)->pluck('id')->toArray();
            $terminais = Terminal::whereIn('usuario_id', $usuariosIds)->orderBy('created_at', 'desc')->get();
        }
        $codigo = $request->codigo;
        $terminal_id = $request->terminal_id;
        $where = "";
        if(Auth::user()->super == "M")
            $where = "where terminal_id in (select id from terminal where usuario_id in (select id from users where manager_id=" . Auth::user()->id . "))";
        

        $pules = DB::select(" 
                SELECT 
                        p.id, p.codigo, p.created_at, u.login, group_concat(n.numero order by n.numero) as numeros, cnc.numero_identificacao, cnc.data_fim, cta.quantidade_numeros, cta.valor_normal, cta.tipo_aposta_id
                FROM
                        (select * from pule $where) p
                INNER JOIN
                        concurso cnc ON (p.concurso_id=cnc.id)
                INNER JOIN
                        cotacao cta ON (p.cotacao_id=cta.id)
                INNER JOIN 
                        terminal t ON (t.id = p.terminal_id)
                INNER JOIN 
                        users u ON (u.id = t.usuario_id)
                INNER JOIN
                        (select * from numero order by numero.numero) n ON (p.id = n.id_pule)
                WHERE 
                        p.status <> 1 AND
                        p.created_at BETWEEN '{$dt_inicial} 00:00:00' AND '{$dt_fim} 23:59:59' AND
                        ('{$codigo}' = '' OR p.codigo LIKE '%{$codigo}%') AND
                        ('$terminal_id' = '' OR p.terminal_id = '{$terminal_id}')
                GROUP BY
                    p.codigo
                ORDER BY p.id
            ");

    	return view('pules.index', compact('dt_inicial', 'dt_fim', 'terminais', 'codigo', 'terminal_id', 'pules')); 
    }

    public function buscar($id)
    {
    	//$dados = $request->all();
    	// if(trim($dados['codigo']) == ""){
    	// 	alert()->error('Código Obrigatório!', 'Erro!');
        // 	return back();
    	// }
    	// $codigo = (int) $dados['codigo'];

    	if(is_numeric($id)){
        	$pule = Pule::where('id', '=', $id)->first();

	        if (empty($pule)){
	        	alert()->error('Código Inválido!', 'Erro!');
	        	return back();
	        }

        	$concurso = Concurso::where('id', '=', $pule['concurso_id'])->first();
        	$cotacao = Cotacao::where('id', '=', $pule['cotacao_id'])->first();

        	if($pule->is_valid == 0){
                $status = "Teste - ";
            }else{
                $status = "";
            }

            if($pule->status == 0){
                $status .= "Aberta";
            }else if($pule->status == 1){
                $status .= "Cancelada";
            }else if($pule->status == 2){
                $status .= "Premiada";
            }else if($pule->status == 3){
                $status .= "Prêmio Retirado";
            }

            if($cotacao->tipo_aposta_id == 1){
                $tipo_aposta = "Seninha";
            }else if($cotacao->tipo_aposta_id == 2){
                $tipo_aposta = "Quininha";
            }else if($cotacao->tipo_aposta_id == 3){
                $tipo_aposta = "Lotinha";
            }

            $numbers = [];
            foreach($pule->numeros()->get() as $number) {
                $numbers[] = $number->numero;
            }
            sort($numbers);

            $pule->numeros = implode(", ", $numbers);

            $premio = $cotacao->valor_normal * $pule->valor;

        	$dados = array('status' => $status, 'tipo_aposta' => $tipo_aposta, 'premio' => $premio);
        	
            return view('pules.form', compact(['pule', 'concurso', 'cotacao', 'dados']));
		}
    }

    public function create()
    {
        $pule = new Pule;
        $concursos = Concurso::orderBy('numero_identificacao')->get();
        $cotacoes = Cotacao::orderBy('id')->get();
        $terminais = Terminal::orderBy('id')->get();

    	return view('pules.form', compact(['pule', 'concursos', 'cotacoes', 'terminais']));
    }

    public function insert(Request $request)
    {
        $dadosPule = $request->all();
        $this->validate($request,[
            'codigo' => 'required|max:5',
            'valor' => 'required',
            'status' => 'required',
            'concurso_id' => 'required',
            'cotacao_id' => 'required',
            'terminal_id' => 'required' 
        ]);

        Pule::create($dadosPule);
        return redirect('/pules');
    }

    public function update($id)
    {
        $this->validate(request(),[
            'codigo' => 'required|max:5',
            'valor' => 'required',
            'status' => 'required',
            'concurso_id' => 'required',
            'cotacao_id' => 'required',
            'terminal_id' => 'required'
        ]);

        Pule::updateOrCreate(
            ['id' => $id],
            request([
                'codigo',
                'valor',
                'status',
                'concurso_id',
                'cotacao_id',
                'terminal_id'
            ])
        );
        return back();
    }

    public function delete($id)
    {
        Pule::destroy($id);
        return back();
    }
}
