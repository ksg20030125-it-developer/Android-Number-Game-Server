<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Usuario;
use App\Terminal;
use App\Cotacao;
use App\Concurso;
use App\Pule;
use App\Numero;
use App\Erros;
use App\Lote;
use Hash;

class ApiController extends Controller
{
    public function __construct()
    {
        
    }

    public function index()
    {
        
    }

    /**get
     * API function
     * Valida dados informados pelo usuário e retorna um usuário
     * Fields: String usuario, String senha
     * @return \Illuminate\Http\Response
     */
    public function validarOperador(Request $request)
    {
        $dados = $request->all();

        if (isset($dados['usuario']) && isset($dados['senha'])) {

            $user = Usuario::where('login',$dados['usuario'])
                                    //->where('status',1)
                                    ->where('super','N')
                                    ->first();

            if ($user) {
                if (Hash::check($dados['senha'], $user->password)) {
    
                    $terminal = Terminal::where('usuario_id',$user->id)
                                    //->where('status',1)
                                    ->first();

                    if ($terminal) {
                        $result['usuario']['login'] = $user->nome;
                        $result['usuario']['id'] = $user->id."";
                        $result['usuario']['showprize'] = $user->showprize."";
                        $result['usuario']['token_acesso'] = "GERAR_TOKEN_DE_ACESSO";
                        $result['terminal']['codigo'] = $terminal->codigo;
                        $result['terminal']['id'] = $terminal->id."";
                    } else {
                        $result['Error'] = true;
                        $result['Message'] = 'Terminal não cadastrado para esse usuário!';
                    }
                    
                } else {
                    $result['Error'] = true;
                    $result['Message'] = 'Login ou senha incorretos!';
                }
            } else {
                $result['Error'] = true;
                $result['Message'] = 'Login ou senha incorretos!';
            }
        } else {
            $result['Error'] = true;
            $result['Message'] = 'Dados não informados!';
        }

        return json_encode($result);
    }

    /**
     * API function
     * Retorna todas as Cotações
     * @return \Illuminate\Http\Response
     */
    public function getAllCotacoesTela(Request $request)
    {
        $dados = $request->all();
        $result = array(
            'cotacoes' => array()
        );

        $cotacoes = Cotacao::select()
                            ->orderBy("tipo_aposta_id", "DESC")
                            ->orderBy("quantidade_numeros", "ASC")
                            ->get();
        
        if ($cotacoes) {
            foreach ($cotacoes as $key => $cotacao) {
                $result['cotacoes'][$key]['id'] = $cotacao->id;
                $result['cotacoes'][$key]['quantidade_numeros'] = $cotacao->quantidade_numeros;
                $result['cotacoes'][$key]['valor_normal'] = $cotacao->valor_normal;
                $result['cotacoes'][$key]['aceite_normal'] = $cotacao->aceite_normal;
                $result['cotacoes'][$key]['valor_especial'] = $cotacao->valor_especial;
                $result['cotacoes'][$key]['aceite_especial'] = $cotacao->aceite_especial;
                $result['cotacoes'][$key]['min_aposta'] = $cotacao->min_aposta;
                $result['cotacoes'][$key]['max_aposta'] = $cotacao->max_aposta;
                $result['cotacoes'][$key]['tipo_aposta'] = $cotacao->tipo_aposta_id == 1 ? "Seninha" : ($cotacao->tipo_aposta_id == 2 ? "Quininha" : "Lotinha");
                $result['cotacoes'][$key]['texto_select'] = $cotacao->quantidade_numeros." números | R$ ".$cotacao->valor_normal;
            }
        }

        return json_encode($result);
    }

    /**
     * API function
     * Retorna todas as Cotações
     * @return \Illuminate\Http\Response
     */
    public function getAllCotacoes(Request $request)
    {
        $dados = $request->all();
        $result = array(
            'cotacoes' => array()
        );

        $cotacoes = Cotacao::select()
                            ->where('tipo_aposta_id', $dados['tipo_aposta_id'])
                            ->orderBy('quantidade_numeros')
                            ->get();
        
        if ($cotacoes) {
            foreach ($cotacoes as $key => $cotacao) {
                $result['cotacoes'][$key]['id'] = $cotacao->id;
                $result['cotacoes'][$key]['quantidade_numeros'] = $cotacao->quantidade_numeros;
                $result['cotacoes'][$key]['valor_normal'] = $cotacao->valor_normal;
                $result['cotacoes'][$key]['aceite_normal'] = $cotacao->aceite_normal;
                $result['cotacoes'][$key]['valor_especial'] = $cotacao->valor_especial;
                $result['cotacoes'][$key]['aceite_especial'] = $cotacao->aceite_especial;
                $result['cotacoes'][$key]['min_aposta'] = $cotacao->min_aposta;
                $result['cotacoes'][$key]['max_aposta'] = $cotacao->max_aposta;
                $result['cotacoes'][$key]['tipo_aposta'] = $cotacao->tipo_aposta_id == 1 ? "Seninha" : ($cotacao->tipo_aposta_id == 2 ? "Quininha" : "Lotinha");
                $result['cotacoes'][$key]['texto_select'] = $cotacao->quantidade_numeros." números | R$ ".$cotacao->valor_normal;
            }
        }

        return json_encode($result);
    }

    /**
     * API function
     * Retorna todos os Concursos
     * @return \Illuminate\Http\Response
     */
    public function getAllConcursos(Request $request)
    {
        //date_default_timezone_set('America/Maceio');

        $data_atual = date('Y-m-d');
        $hora_atual = date('H:i:s');

        $dados = $request->all();
        $dias = array('0' => 'DOM', '1' => 'SEG', '2' => 'TER',
                    '3' => 'QUA', '4' => 'QUI', '5' => 'SEX', '6' => 'SAB');

        if (isset($dados['tipo_aposta_id'])) {
            $result = array(
                'concursos' => array()
            );
            
            $concursos = DB::select("SELECT concurso.id as id,concurso.numero_identificacao as numero_id,
                                concurso.data_fim as data_fim2,
                                DATE_FORMAT(concurso.data_fim, '%d/%m/%Y') as data_fim,
                                concurso.hora_fim,tipo_aposta.nome as tipo_aposta, concurso.tipo_aposta_id
                            FROM concurso
                            INNER JOIN tipo_aposta ON(tipo_aposta.id = concurso.tipo_aposta_id)
                            where tipo_aposta_id = :tipo_aposta_id
                                and ((data_fim = :data_atual and tipo_aposta.encerramento >= :hora_atual) or (data_fim > :dat))
                            ORDER BY numero_identificacao ASC
                            limit 5", ['tipo_aposta_id' => $dados['tipo_aposta_id'], 'data_atual' => $data_atual, 'hora_atual' => $hora_atual, 'dat' => $data_atual]);
   
            if ($concursos) { 
                foreach ($concursos as $key => $concurso) {
                    $dayofweek = date('w', strtotime($concurso->data_fim2));
                    $temp = explode("-",$concurso->data_fim2);
                    $dia_formatado = $dias[$dayofweek].", ".$temp[2]."/".$temp[1];

                    $result['concursos'][$key]['id'] = $concurso->id;
                    $result['concursos'][$key]['numero_id'] = $concurso->numero_id;
                    $result['concursos'][$key]['data_fim'] = $concurso->data_fim;
                    $result['concursos'][$key]['hora_fim'] = $concurso->hora_fim;
                    $result['concursos'][$key]['tipo_aposta'] = $concurso->tipo_aposta;
                    $result['concursos'][$key]['data_extenso'] = $dia_formatado;
                    $result['concursos'][$key]['texto_select'] = "Concurso nº ".$concurso->numero_id." | ".$dia_formatado;
                }
            }
        } else {
            $result['Error'] = true;
            $result['Message'] = 'Tipo de Aposta não informado!';
        }
        //return response()->json($result);

        return json_encode($result);
    }

    public function createLote(Request $request) {
        $idLote = Lote::insertGetId([
            'num_lote' => rand(1,99999999)
        ]);

        return json_encode("".$idLote);
    }

    /**
     * API function
     * 
     * @return \Illuminate\Http\Response
     */
    public function createPule(Request $request) {
        //date_default_timezone_set('America/Maceio');
        
        $dados = $request->all();

        // Testa se dados foram enviados ou estão no formato correto
        // if (!isset($dados['terminal']) || !isset($dados['valor']) || !is_numeric($dados['valor']) || !isset($dados['concurso']) || !is_numeric($dados['concurso']) || !isset($dados['cotacao']) || !is_numeric($dados['cotacao']) || !isset($dados['numeros']) || $dados['numeros'] == '') {
        //     $result['Error'] = true;
        //     $result['Message'] = 'Dados incompletos!';
        //     $result['Message'] = $dados["bilhetes"];

        //     return json_encode($result);
        // }
        if (!isset($dados['bilhetes'])) {
            $result['Error'] = true;
            $result['Message'] = 'Dados incompletos!';

            return json_encode($result);
        }
        $bilhetes = json_decode($dados["bilhetes"], true);
        $result['bilhete']['codigo'] = "";

        foreach ($bilhetes as $bilhete) {
            if (!isset($bilhete['lote']))
                $bilhete['lote'] = 0;

            $is_teste = DB::select("SELECT 1 as teste
                                    FROM terminal t
                                    INNER JOIN users u  
                                    WHERE t.id = :terminal AND (t.status = 0 OR u.status = 0) LIMIT 1",
                                    ['terminal' => $bilhete['terminal_id'] ]);

            // Testes referentes a cotação
            $cotacao = Cotacao::where('id',$bilhete['cotacao']["id"])
                                        ->first();
            
            // Testa se a cotação existe
            if (!$cotacao) {
                $result['Error'] = true;
                $result['Message'] = 'Cotação inválida!';

                return json_encode($result);
            } else {
                // $bilhete['numeros'] = str_replace("[","", $bilhete['numeros']);
                // $bilhete['numeros'] = str_replace("]","", $bilhete['numeros']);

                $numeros = $bilhete['numeros'];

                // Testa se a quantidade de números escolhida bate com a da cotação
                if (sizeof($numeros) != $cotacao->quantidade_numeros) {
                    $result['Error'] = true;
                    $result['Message'] = 'Quantidade de números diferente da cotação escolhida!';

                    return json_encode($result);
                }

                // Testa se o valor informado está dentro do range permitido para a pule
                if ($bilhete['valor'] < $cotacao->min_aposta || $bilhete['valor'] > $cotacao->max_aposta) {
                    $result['Error'] = true;
                    $result['Message'] = $bilhete['valor'].'Valor não permitido para a cotação escolhida!'.$cotacao->max_aposta;

                    return json_encode($result);
                }
            }

            $idPule = Pule::insertGetId([
                'valor' => $bilhete['valor'],
                'concurso_id' => $bilhete['concurso']["id"],
                'cotacao_id' => $bilhete['cotacao']["id"],
                'status' => '0',
                'terminal_id' => $bilhete['terminal_id'],
                'created_at' => \Carbon\Carbon::now(),
                'created_by' => $bilhete['usuario_id'],
                'is_valid' => isset($is_teste[0]->teste) ? false : true,
                'id_lote' => $bilhete['lote'] != 0 ? $bilhete['lote'] : null
            ]);

            $pule = Pule::where('id',$idPule)->first();
            $codigoPule = $pule->geraCodigo($cotacao->tipo_aposta_id);
            Pule::where('id',$idPule)->update(['codigo' => $codigoPule]);
            
            foreach ($numeros as $numero) {
                Numero::insert([
                    'numero' => $numero,
                    'id_pule' => $idPule
                ]);
            }
            if($result['bilhete']['codigo'] == "") {
                $result['bilhete']['codigo'] = $codigoPule;
            }
            else {
                $result['bilhete']['codigo'] = $result['bilhete']['codigo'] . "," . $codigoPule;
            }
        }
        
        return json_encode($result);
    }

    /**
     * API function
     * Retorna uma Pule, pelo Código
     * @return \Illuminate\Http\Response
     */
    public function getPule(Request $request){
        $dados = $request->all();

        $pule = DB::select("SELECT 
                p.valor, p.codigo, u.login as usuario, p.status, p.created_at, p.updated_at,
                c.tipo_aposta_id, c.valor_normal, c.quantidade_numeros,
                DATE_FORMAT(p.created_at, '%d/%m/%Y %H:%i:%s') as data_pule,
                DATE_FORMAT(p.updated_at, '%d/%m/%Y %H:%i:%s') as data_pule1,
                con.numero_identificacao, group_concat(n.numero) as numero,
                u.login as usuario_criou,
                u1.login as usuario_alterou,
                p.is_valid,
                p.id_lote as lote,
                l.num_lote
                FROM pule p      
                INNER JOIN cotacao c ON(p.cotacao_id = c.id)
                INNER JOIN concurso con ON(p.concurso_id = con.id)
                INNER JOIN numero n ON (p.id = n.id_pule)
                INNER JOIN users u ON (p.created_by = u.id)
                LEFT JOIN users u1 ON (p.updated_by = u1.id)
                LEFT JOIN lote l ON (p.id_lote = l.id)
                where p.codigo = :codigo LIMIT 1", ['codigo' => $dados['codigo'] ]);

        // Testa se a pule existe
        $pule = $pule[0];

        if ($pule->codigo == "") {
            $result['Error'] = true;
            $result['Message'] = 'Código inválido!';
        } else {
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

            if($pule->tipo_aposta_id == 1){
                $tipo_aposta = "Seninha";
            }else if($pule->tipo_aposta_id == 2){
                $tipo_aposta = "Quininha";
            }else if($pule->tipo_aposta_id == 3){
                $tipo_aposta = "Lotinha";
            }

            $numeros = $pule->numero;
            $numeros = array_map('intval', explode("," , $numeros));
            sort($numeros);
            
            $result['bilhete']['valor'] = $pule->valor;
            $result['bilhete']['codigo'] = $pule->codigo;
            $result['bilhete']['usuario'] = ($pule->status == 0 || $pule->status == 2) ? $pule->usuario_criou : $pule->usuario_alterou;
            $result['bilhete']['status'] = $status;
            $result['bilhete']['data'] = ($pule->status == 0 || $pule->status == 2) ? $pule->data_pule : $pule->data_pule1;
            $result['bilhete']['lote'] = $pule->lote;
            $result['bilhete']['num_lote'] = $pule->num_lote;

            $result['bilhete']['cotacao']['tipo_aposta'] = $tipo_aposta;
            $result['bilhete']['cotacao']['valor_normal'] = (double) $pule->valor_normal;
            $result['bilhete']['cotacao']['quantidade_numeros'] = $pule->quantidade_numeros;
            
            $result['bilhete']['concurso']['numero_id'] = $pule->numero_identificacao;

            $result['bilhete']['numeros'] = $numeros;
        }

        // Json esperado.
        // {"bilhete":{"valor":"25.00","codigo":"f7fe9","usuario":"Operador 1","status":"Aberta","data":"17\/02\/2019","cotacao":{"tipo_aposta":"Seninha","valor_normal":20,"quantidade_numeros":15},"concurso":{"numero_id":2001},"numeros":[0,5,6,7,11,20,21,27,28,33,46,47,55,59,60]}}
        return json_encode($result);
    }
    /**
     * API function
     * Retorna uma Pule, pelo Código
     * @return \Illuminate\Http\Response
     */
    public function getPuleRepetir(Request $request){
        $dados = $request->all();
        $result = "";

        $dados['codigo'] = str_replace("null", "", $dados['codigo']);

        $dados['codigo'] = explode(",", $dados['codigo']);
        $dados['codigo'] = "'".implode("','", $dados['codigo'])."'";

        $pules = DB::select("SELECT 
                p.valor, p.codigo, p.status, DATE_FORMAT(p.created_at, '%d/%m/%Y %H:%i:%s') as data_pule,
                DATE_FORMAT(p.updated_at, '%d/%m/%Y %H:%i:%s') as data_pule1,
                c.tipo_aposta_id, c.quantidade_numeros, c.valor_normal,
                con.numero_identificacao, DATE_FORMAT(con.data_fim, '%d/%m/%Y') as data_fim, group_concat(n.numero) as numero,
                u.login as usuario_criou,
                u1.login as usuario_alterou,
                p.is_valid,
                p.id_lote,
                l.num_lote
                FROM pule p      
                INNER JOIN cotacao c ON(p.cotacao_id = c.id)
                INNER JOIN concurso con ON(p.concurso_id = con.id)
                INNER JOIN numero n ON (p.id = n.id_pule)
                INNER JOIN users u ON (p.created_by = u.id)
                LEFT JOIN users u1 ON (p.updated_by = u1.id)
                LEFT JOIN lote l on (p.id_lote = l.id)
                where p.codigo IN ({$dados['codigo']}) OR l.num_lote = " . $dados['codigo'] . "
                group by p.codigo
                order by c.tipo_aposta_id,con.numero_identificacao");

        $result = array();
        
        foreach($pules as $key => $pule){
            
            // if($pule->is_valid == 0){
            //     $status = "Teste - ";
            // }else{
            //     $status = "";
            // }
            $status = "";
            if($pule->status == 0){
                $status .= "Aberta";
            }else if($pule->status == 1){
                $status .= "Cancelada";
            }else if($pule->status == 2){
                $status .= "Premiada";
            }else if($pule->status == 3){
                $status .= "Prêmio Retirado";
            }

            if($pule->tipo_aposta_id == 1){
                $tipo_aposta = "Seninha";
            }else if($pule->tipo_aposta_id == 2){
                $tipo_aposta = "Quininha";
            }else if($pule->tipo_aposta_id == 3){
                $tipo_aposta = "Lotinha";
            }

            $numeros = $pule->numero;
            $numeros = array_map('intval', explode("," , $numeros));
            sort($numeros);

	        $result[$key] = array();
            $result[$key]['valor'] = (double) $pule->valor;
            $result[$key]['codigo'] = $pule->codigo;
            $result[$key]['usuario'] = ($pule->status == 0 || $pule->status == 2) ? $pule->usuario_criou : $pule->usuario_alterou;
            $result[$key]['numbers'] = implode(" - ", $numeros);
            $result[$key]['numeros'] = $numeros;
            $result[$key]['status'] = $status;
            $result[$key]['data'] = ($pule->status == 0 || $pule->status == 2) ? $pule->data_pule : $pule->data_pule1;

            $result[$key]['cotacao']['tipo_aposta'] = $tipo_aposta;
            $result[$key]['cotacao']['valor_normal'] = (double) $pule->valor_normal;
            $result[$key]['cotacao']['quantidade_numeros'] = $pule->quantidade_numeros;
            
            $result[$key]['concurso']['numero_id'] = $pule->numero_identificacao;
            $result[$key]['concurso']['data_fim'] = $pule->data_fim;
        }

        $array['bilhetes'] = $result;
        // var_dump($array); die;

        return json_encode($array);
    }

    /**
     * API function
     * Retorna várias, pelo Código
     * @return \Illuminate\Http\Response
     */
    public function getPules(Request $request){
        $dados = $request->all();
        $result = "";

        $dados['codigo'] = str_replace("null", "", $dados['codigo']);

        $dados['codigo'] = explode(",", $dados['codigo']);
        $dados['codigo'] = "'".implode("','", $dados['codigo'])."'";

        $pules = DB::select("SELECT 
                p.valor, p.codigo, p.status, DATE_FORMAT(p.created_at, '%d/%m/%Y %H:%i:%s') as data_pule,
                DATE_FORMAT(p.updated_at, '%d/%m/%Y %H:%i:%s') as data_pule1,
                c.tipo_aposta_id, c.quantidade_numeros, c.valor_normal,
                con.numero_identificacao, DATE_FORMAT(con.data_fim, '%d/%m/%Y') as data_fim, group_concat(n.numero ORDER BY n.id_numero ) as numero,
                u.login as usuario_criou,
                u1.login as usuario_alterou,
                p.is_valid,
                p.id_lote as lote,
                l.num_lote
                FROM pule p      
                INNER JOIN cotacao c ON(p.cotacao_id = c.id)
                INNER JOIN concurso con ON(p.concurso_id = con.id)
                INNER JOIN numero n ON (p.id = n.id_pule)
                INNER JOIN users u ON (p.created_by = u.id)
                LEFT JOIN users u1 ON (p.updated_by = u1.id)
                LEFT JOIN lote l ON (p.id_lote = l.id)
                where p.codigo IN ({$dados['codigo']})
                group by p.codigo
                order by c.tipo_aposta_id,con.numero_identificacao");

        $result = array();
        
        foreach($pules as $key => $pule){
            
            // if($pule->is_valid == 0){
            //     $status = "Teste - ";
            // }else{
            //     $status = "";
            // }
            $status = "";
            if($pule->status == 0){
                $status .= "Aberta";
            }else if($pule->status == 1){
                $status .= "Cancelada";
            }else if($pule->status == 2){
                $status .= "Premiada";
            }else if($pule->status == 3){
                $status .= "Prêmio Retirado";
            }

            if($pule->tipo_aposta_id == 1){
                $tipo_aposta = "Seninha";
            }else if($pule->tipo_aposta_id == 2){
                $tipo_aposta = "Quininha";
            }else if($pule->tipo_aposta_id == 3){
                $tipo_aposta = "Lotinha";
            }

            $numeros = $pule->numero;
            $numeros = array_map('intval', explode("," , $numeros));
            sort($numeros);

	        $result[$key] = array();
            $result[$key]['valor'] = (double) $pule->valor;
            $result[$key]['codigo'] = $pule->codigo;
            $result[$key]['usuario'] = ($pule->status == 0 || $pule->status == 2) ? $pule->usuario_criou : $pule->usuario_alterou;
            $result[$key]['numbers'] = implode(" - ", $numeros);
            $result[$key]['status'] = $status;
            $result[$key]['data'] = ($pule->status == 0 || $pule->status == 2) ? $pule->data_pule : $pule->data_pule1;
            $result[$key]['lote'] = $pule->lote;
            $result[$key]['num_lote'] = $pule->num_lote;

            $result[$key]['cotacao']['tipo_aposta'] = $tipo_aposta;
            $result[$key]['cotacao']['valor_normal'] = (double) $pule->valor_normal;
            $result[$key]['cotacao']['quantidade_numeros'] = $pule->quantidade_numeros;
            
            $result[$key]['concurso']['numero_id'] = $pule->numero_identificacao;
            $result[$key]['concurso']['data_fim'] = $pule->data_fim;
        }

        $array['bilhetes'] = $result;
        // var_dump($array); die;

        return json_encode($array);
    }

    /**
     * API function
     * Cancela uma Pule
     * @return \Illuminate\Http\Response
     */
    public function cancelarPule(Request $request){
        //date_default_timezone_set('America/Maceio');
        $dados = $request->all();

        $pule = Pule::where('codigo',$dados['codigo'])
                        ->first();

        $agora = date("Y-m-d H:i:s");

        // Testa se a pule existe
        if (!$pule) {
            $result['Error'] = true;
            $result['Message'] = 'Pule não encontrada!';
        } else {
            // altera o status da Pule ABERTA para cancelada!
            if($pule->status == 0){
                Pule::where('id',$pule->id)->update(['status' => 1, 'updated_at' => $agora, 'updated_by' => $dados['userid']]);

                $result['Error'] = false;
                $result['Message'] = 'Pule cancelada!';
            }elseif($pule->status == 1){
                $result['Error'] = true;
                $result['Message'] = 'Pule já Cancelada!';
            }elseif($pule->status > 1){
                $result['Error'] = true;
                $result['Message'] = 'Impossível cancelar Pule Premiada!';
            }
        }

        return json_encode($result);
    }

    /**
     * API function
     * Marca uma Pule como Paga
     * @return \Illuminate\Http\Response
     */
    public function pagarPule(Request $request){
        //date_default_timezone_set('America/Maceio');
        $dados = $request->all();

        $pule = Pule::where('codigo',$dados['codigo'])
                        ->first();

        $agora = date("Y-m-d H:i:s");

        // Testa se a pule existe
        if (!$pule) {
            $result['Error'] = true;
            $result['Message'] = 'Pule não encontrada!';
        } else {
            // altera o status da Pule Premiada para Prêmio Retirado!
            if($pule->status == 2){
                Pule::where('id',$pule->id)->update(['status' => 3, 'updated_at' => $agora, 'updated_by' => $dados['userid']]);

                $result['Error'] = false;
                $result['Message'] = 'Pule Paga!';
            }elseif($pule->status == 1){
                $result['Error'] = true;
                $result['Message'] = 'Pule Cancelada!';
            }elseif($pule->status == 3){
                $result['Error'] = true;
                $result['Message'] = 'Pule já Premiada!';
            }elseif($pule->status == 0){
                $result['Error'] = true;
                $result['Message'] = 'Pule não foi premiada!';
            }
        }

        return json_encode($result);
    }

    /**
     * API function
     * Retorna o resultado de um concurso
     * @return \Illuminate\Http\Response
     */
    public function resultadoConcurso(Request $request){
        $dados = $request->all();

        $concurso = DB::select("SELECT 
                c.numero_identificacao, group_concat(n.numero) as numero, c.status,
                DATE_FORMAT(c.data_fim, '%d/%m/%Y') as data_fim, c.tipo_aposta_id
                FROM concurso c
                LEFT JOIN numero n ON (n.id_concurso = c.id)                
                where c.tipo_aposta_id = :tipo_aposta_id and c.numero_identificacao = :codigo
                LIMIT 1",
                ['tipo_aposta_id' => $dados['tipo_aposta_id'], 'codigo' => $dados['codigo'] ]);

        // Testa se o concurso existe
        $concurso = $concurso[0];

        if ($concurso->numero_identificacao == "") {
            $result['Error'] = true;
            $result['Message'] = 'Concurso não encontrado!';
        }elseif ($concurso->numero == "") { 
            $result['Error'] = true;
            $result['Message'] = 'Concurso ainda sem resultado!';
        }else {
            if($concurso->tipo_aposta_id == 1){
                $tipo_aposta = "Seninha";
            }else if($concurso->tipo_aposta_id == 2){
                $tipo_aposta = "Quininha";
            }else if($concurso->tipo_aposta_id == 3){
                $tipo_aposta = "Lotinha";
            }
            $result['Error'] = false;
            $result['Message'] = 'Ok!';

            $result['bilhete']['cotacao']['tipo_aposta'] = $tipo_aposta;
            $result['bilhete']['concurso']['numero_id'] = $concurso->numero_identificacao;
            $result['bilhete']['concurso']['data_fim'] = $concurso->data_fim;
            $result['bilhete']['status'] = $concurso->numero;
        }

        return json_encode($result);
    }

    /**
     * API function
     * Grava os erros enviados pela aplicação
     * @return \Illuminate\Http\Response
     */
    public function informarErro(Request $request){
        //date_default_timezone_set('America/Maceio');
        
        $dados = $request->all();
        
        if (isset($dados['tipo']) && isset($dados['erro']) && isset($dados['descricao']) && isset($dados['usuario']) && $dados['tipo'] != '' && $dados['erro'] != '' && $dados['descricao'] != '' && $dados['usuario'] != '') {

            Erros::insert([
                'tipo' => $dados['tipo'],
                'erro' => $dados['erro'],
                'descricao' => $dados['descricao'],
                'usuario' => $dados['usuario']
            ]);
            $result['Error'] = false;
            $result['Message'] = 'Informação enviada!';
        } else {
            $result['Error'] = true;
            $result['Message'] = 'Dados incorretos!';
        }

        return json_encode($result);
    } 

    /**
     * API function
     * Grava os erros enviados pela aplicação
     * @return \Illuminate\Http\Response
     */
    public function obterHistoricos(Request $request){
        //date_default_timezone_set('America/Maceio');

        $dados = $request->all();

        $dt_inicial = date_create_from_format("d/m/Y", $request->dt_inicial)->format("Y-m-d");
        $dt_fim = date_create_from_format("d/m/Y", $request->dt_final)->format("Y-m-d");
        $terminal = $request->terminal;
        
        $relatorio = DB::select("
            SELECT 
                sum(valor) as total 
            FROM 
                pule p 
            WHERE
                status <> 1 AND p.terminal_id='{$terminal}' AND
                p.created_at BETWEEN '{$dt_inicial} 00:00:00' AND '{$dt_fim} 23:59:59';

        ");

        $premios =  DB::select("
            SELECT 
                sum(c.valor_normal * p.valor) as premios
            FROM 
                pule p
            INNER JOIN 
                cotacao c ON (c.id = p.cotacao_id)
            WHERE 
                p.status IN (2,3) AND p.terminal_id='{$terminal}' AND
                p.created_at BETWEEN '{$dt_inicial} 00:00:00' AND '{$dt_fim} 23:59:59';

        ");

        $comissoes = DB::select(" 
            SELECT 
                u.apelido,p.terminal_id, sum(p.valor) as total,(sum(p.valor) * (t.comissao/100) ) as comissao, 
                (SELECT sum(c.valor_normal * x.valor) FROM pule x 
                    INNER JOIN cotacao c ON (x.cotacao_id = c.id) 
                    WHERE x.terminal_id = t.id AND
                    x.status in (2,3) AND x.created_at BETWEEN '{$dt_inicial} 00:00:00' AND '{$dt_fim} 23:59:59'
                ) as premios
            FROM
                pule p
            INNER JOIN 
                terminal t ON (t.id = p.terminal_id)
            INNER JOIN 
                users u ON (u.id = t.usuario_id)
            WHERE 
                p.status <> 1  AND p.terminal_id='{$terminal}' AND
                p.created_at BETWEEN '{$dt_inicial} 00:00:00' AND '{$dt_fim} 23:59:59'
            GROUP BY 
                terminal_id;
        ");
        
        $relatorioV = 0;
        $premiosV = 0;
        $comissoesV = 0;

        if(count($relatorio) > 0)
            $relatorioV = round($relatorio[0]->total ?? 0, 2);

        if(count($premios) > 0)
            $premiosV = round($premios[0]->premios ?? 0, 2);
            
        if(count($comissoes) > 0)
            $comissoesV = round($comissoes[0]->comissao ?? 0, 2);

        $values["relatorio"] = $relatorioV;
        $values["premios"] = $premiosV;
        $values["comissoes"] = $comissoesV;
        $values["saldo"] = $relatorioV - $premiosV - $comissoesV;

        $result['Message'] = json_encode($values);

        return json_encode($result);
    } 

    
    /**
     * API function
     * Grava os erros enviados pela aplicação
     * @return \Illuminate\Http\Response
     */
    public function obterMovimentacoes(Request $request){
        //date_default_timezone_set('America/Maceio');
        
        $dados = $request->all();

        $dt_inicial = date_create_from_format("d/m/Y", $request->dt_inicial)->format("Y-m-d");
        $dt_fim = date_create_from_format("d/m/Y", $request->dt_final)->format("Y-m-d");
        $terminal = $request->terminal;
        
        $dados = $request->all();
        $result = "";

        $pules = DB::select("SELECT 
                p.valor, p.codigo, p.status, DATE_FORMAT(p.created_at, '%d/%m/%Y %H:%i:%s') as data_pule,
                DATE_FORMAT(p.updated_at, '%d/%m/%Y %H:%i:%s') as data_pule1,
                c.tipo_aposta_id, c.quantidade_numeros, c.valor_normal,
                con.numero_identificacao, DATE_FORMAT(con.data_fim, '%d/%m/%Y') as data_fim, group_concat(n.numero ORDER BY n.id_numero ) as numero,
                u.login as usuario_criou,
                u1.login as usuario_alterou,
                p.is_valid,
                p.id_lote as lote,
                l.num_lote
                FROM pule p      
                INNER JOIN cotacao c ON(p.cotacao_id = c.id)
                INNER JOIN concurso con ON(p.concurso_id = con.id)
                INNER JOIN numero n ON (p.id = n.id_pule)
                INNER JOIN users u ON (p.created_by = u.id)
                LEFT JOIN users u1 ON (p.updated_by = u1.id)
                LEFT JOIN lote l ON (p.id_lote = l.id)
                where p.created_at BETWEEN '{$dt_inicial} 00:00:00' AND '{$dt_fim} 23:59:00' AND
                    p.terminal_id='{$terminal}'
                group by p.codigo
                order by c.tipo_aposta_id,con.numero_identificacao");

        $result = array();
        
        foreach($pules as $key => $pule){
            
            // if($pule->is_valid == 0){
            //     $status = "Teste - ";
            // }else{
            //     $status = "";
            // }
            $status = "";
            if($pule->status == 0){
                $status .= "Aberta";
            }else if($pule->status == 1){
                $status .= "Cancelada";
            }else if($pule->status == 2){
                $status .= "Premiada";
            }else if($pule->status == 3){
                $status .= "Prêmio Retirado";
            }

            if($pule->tipo_aposta_id == 1){
                $tipo_aposta = "Seninha";
            }else if($pule->tipo_aposta_id == 2){
                $tipo_aposta = "Quininha";
            }else if($pule->tipo_aposta_id == 3){
                $tipo_aposta = "Lotinha";
            }

            $numeros = $pule->numero;
            $numeros = array_map('intval', explode("," , $numeros));
            sort($numeros);

	        $result[$key] = array();
            $result[$key]['valor'] = (double) $pule->valor;
            $result[$key]['codigo'] = $pule->codigo;
            $result[$key]['usuario'] = ($pule->status == 0 || $pule->status == 2) ? $pule->usuario_criou : $pule->usuario_alterou;
            $result[$key]['numbers'] = implode(" - ", $numeros);
            $result[$key]['status'] = $status;
            $result[$key]['data'] = ($pule->status == 0 || $pule->status == 2) ? $pule->data_pule : $pule->data_pule1;
            $result[$key]['lote'] = $pule->lote;
            $result[$key]['num_lote'] = $pule->num_lote;

            $result[$key]['cotacao']['tipo_aposta'] = $tipo_aposta;
            $result[$key]['cotacao']['valor_normal'] = (double) $pule->valor_normal;
            $result[$key]['cotacao']['quantidade_numeros'] = $pule->quantidade_numeros;
            
            $result[$key]['concurso']['numero_id'] = $pule->numero_identificacao;
            $result[$key]['concurso']['data_fim'] = $pule->data_fim;
        }

        $array['bilhetes'] = $result;
        // var_dump($array); die;

        return json_encode($array);
    } 
}
