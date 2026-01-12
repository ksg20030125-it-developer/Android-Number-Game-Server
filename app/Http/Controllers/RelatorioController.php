<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RelatorioController extends Controller
{
     public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index(){
        $dt_inicial = date("mm/dd/yyyy");
        $dt_fim = date("mm/dd/yyyy");

        return view('relatorios.index',  compact('dt_inicial','dt_fim'));
    }

    public function movimentacoes(Request $request){

        $dt_inicial = $request->dt_inicio;
        $dt_fim = $request->dt_fim;

        $sdate = date("Y-m-d", strtotime($dt_inicial));
        $edate = date("Y-m-d", strtotime($dt_fim));

        $where = "";
        if(Auth::user()->super == "M")
            $where = "where terminal_id in (select id from terminal where usuario_id in (select id from users where manager_id=" . Auth::user()->id . "))";
        
        $relatorio = DB::select("
            SELECT 
                sum(valor) as total 
            FROM 
                (select * from pule $where) p 
            WHERE
                status <> 1 AND
                p.created_at BETWEEN '{$sdate} 00:00:00' AND '{$edate} 23:59:59';

        ");

        $premios =  DB::select("
            SELECT 
                sum(c.valor_normal * p.valor) as premios
            FROM 
                (select * from pule $where) p
            INNER JOIN 
                cotacao c ON (c.id = p.cotacao_id)
            WHERE 
                p.status IN (2,3) AND
                p.created_at BETWEEN '{$sdate} 00:00:00' AND '{$edate} 23:59:59';

        ");

        $comissoes = DB::select(" 
            SELECT 
                u.apelido,p.terminal_id, sum(p.valor) as total,(sum(p.valor) * (t.comissao/100) ) as comissao, 
                (SELECT sum(c.valor_normal * x.valor) FROM pule x 
                    INNER JOIN cotacao c ON (x.cotacao_id = c.id) 
                    WHERE x.terminal_id = t.id AND
                    x.status in (2,3) AND x.created_at BETWEEN '{$sdate} 00:00:00' AND '{$edate} 23:59:59'
                ) as premios
            FROM
                (select * from pule $where) p
            INNER JOIN 
                terminal t ON (t.id = p.terminal_id)
            INNER JOIN 
                users u ON (u.id = t.usuario_id)
            WHERE 
                p.status <> 1  AND 
                p.created_at BETWEEN '{$sdate} 00:00:00' AND '{$edate} 23:59:59'
            GROUP BY 
                terminal_id;
        ");
        $total_comissoes = 0.00;
        
        foreach ($comissoes as $operador) {
            $total_comissoes  += (double) $operador->comissao;
        }
        
        return view('relatorios.index', compact('relatorio','premios','comissoes','total_comissoes', 'dt_inicial', 'dt_fim'));
       
    }
}
