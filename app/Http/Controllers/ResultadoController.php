<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Numero;
use App\Concurso;
use App\TipoAposta;

class ResultadoController extends Controller
{
    public function __construct(){
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index()
    {   
        $concursos_seninha = Concurso::where('tipo_aposta_id',1)
                                ->where('status',0)
                                ->orderBy('numero_identificacao','asc')
                                ->get();

        $concursos_quininha = Concurso::where('tipo_aposta_id',2)
                                  ->where('status',0)
                                  ->orderBy('numero_identificacao','asc')
                                  ->get();
                                  
        $concursos_lotinha = Concurso::where('tipo_aposta_id',3)
                                ->where('status',0)
                                ->orderBy('numero_identificacao','asc')
                                ->get();
        
    	return view('resultados.index', compact('concursos_seninha','concursos_quininha', 'concursos_lotinha'));
    }

    public function insert(Request $request)
    {  
        $tipo = $request->tipo_aposta_id;  
        $concurso = $request->concurso;
        $numeros = explode(";",$request->numeros);
       
        $i = Numero::where('id_concurso',$concurso)
                 ->count();
        
        if($i > 0){
            alert()->success("Resultado Cadastrado com Sucesso, Pules atualizadas!", 'Tudo Certo!')->html()->persistent('Entendi');
        }else{
            // INSERE OS NUMEROS
            foreach ($numeros as $numero) {
                Numero::insert([
                    'numero' => $numero,
                    'id_pule'=> '0',
                    'id_concurso' => $concurso
                ]);
                
            }
            
            // ATUALIZA O CONCURSO
            Concurso::where('id',$concurso)->update(['status' => 1]);
            if($tipo == 1){
                $tam = 6;
            }else {
                $tam = 5;
            }
            
            // ATUALIZA AS PULES
            DB::select("UPDATE pule p
                            JOIN (
                                SELECT 
                                    id_pule as id
                                FROM 
                                    numero 
                                WHERE 
                                    id_pule IN (SELECT id FROM pule WHERE concurso_id = {$concurso}) AND
                                    numero IN (SELECT numero FROM numero WHERE id_concurso = {$concurso})
                                GROUP BY id_pule
                                HAVING count(*) = {$tam} 
                            ) as premiadas ON (premiadas.id = p.id)
                            SET status = 2");
            
            alert()->success("Resultado Cadastrado com Sucesso, Pules atualizadas!", 'Tudo Certo!')->html()->persistent('Entendi');
        }
        return back();

    }

    
        
}