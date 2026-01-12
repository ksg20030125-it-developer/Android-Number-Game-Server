<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Pule;
use App\Concurso;
use App\Cotacao;
use App\Terminal;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $firstDayOfMonth = date('Y-m-01');
        $lastDayOfMonth = date("Y-m-t", strtotime($firstDayOfMonth));
        $puleThisMonthCount = Pule::where('created_at', '>=', $firstDayOfMonth)->where('created_at', '<=', $lastDayOfMonth . " 23:59:59")->count();
        $puleThisMonthCancelCount = Pule::where('created_at', '>=', $firstDayOfMonth)->where('created_at', '<=', $lastDayOfMonth . " 23:59:59")->where('status', 1)->count();

        $day = date('w');
        $week_start = date('Y-m-d', strtotime('-'.$day.' days'));
        $week_end = date('Y-m-d', strtotime('+'.(7-$day).' days'));
        $puleThisWeekCount = Pule::where('created_at', '>=', $week_start)->Where('created_at', '<', $week_end)->count();
        $puleThisWeekCancelCount = Pule::where('created_at', '>=', $week_start)->Where('created_at', '<', $week_end)->where('status', 1)->count();
        
        $today_start = date('Y-m-d');
        $today_end = date('Y-m-d', strtotime('+1 day'));
        $puleTodayCount = Pule::where('created_at', '>=', $today_start)->Where('created_at', '<', $today_end)->count();
        $puleTodayCancelCount = Pule::where('created_at', '>=', $today_start)->Where('created_at', '<', $today_end)->where('status', 1)->count();

        $pule = array(
            "today" => array($puleTodayCount, $puleTodayCancelCount),
            "thisweek" => array($puleThisWeekCount, $puleThisWeekCancelCount),
            "thismonth" => array($puleThisMonthCount, $puleThisMonthCancelCount),
        );

        $premios = array(
            "today" => array(0, 0),
            "thisweek" => array(0, 0),
            "thismonth" => array(0, 0),
        );
        $premiosdb =  DB::select("
            SELECT 
                sum(c.valor_normal * p.valor) as premios
            FROM 
                pule p
            INNER JOIN 
                cotacao c ON (c.id = p.cotacao_id)
            WHERE 
                p.status IN (2,3) AND
                p.created_at BETWEEN '{$firstDayOfMonth} 00:00:00' AND '{$lastDayOfMonth} 23:59:59';

        ");
        if(count($premiosdb) > 0)
            $premios["thismonth"][0] = round($premiosdb[0]->premios ?? 0, 2);

        $premiosdb =  DB::select("
            SELECT 
                sum(c.valor_normal * p.valor) as premios
            FROM 
                pule p
            INNER JOIN 
                cotacao c ON (c.id = p.cotacao_id)
            WHERE 
                p.status IN (2,3) AND
                p.created_at BETWEEN '{$week_start} 00:00:00' AND '{$week_end} 00:00:00';

        ");
        if(count($premiosdb) > 0)
            $premios["thisweek"][0] = round($premiosdb[0]->premios ?? 0, 2);
            
        $premiosdb =  DB::select("
            SELECT 
                sum(c.valor_normal * p.valor) as premios
            FROM 
                pule p
            INNER JOIN 
                cotacao c ON (c.id = p.cotacao_id)
            WHERE 
                p.status IN (2,3) AND
                p.created_at BETWEEN '{$today_start} 00:00:00' AND '{$today_end} 00:00:00';

        ");
        if(count($premiosdb) > 0)
            $premios["today"][0] = round($premiosdb[0]->premios ?? 0, 2);

        $concursoThisMonthCount = Concurso::where('data_fim', '>=', $firstDayOfMonth)->where('data_fim', '<=', $lastDayOfMonth)->count();
        $concursoThisMonthCancelCount = Concurso::where('data_fim', '>=', $firstDayOfMonth)->where('data_fim', '<=', $lastDayOfMonth)->where('status', 1)->count();

        $concursoThisWeekCount = Concurso::where('data_fim', '>=', $week_start)->Where('data_fim', '<', $week_end)->count();
        $concursoThisWeekCancelCount = Concurso::where('data_fim', '>=', $week_start)->Where('data_fim', '<', $week_end)->where('status', 1)->count();
        
        $concursoTodayCount = Concurso::where('data_fim', '>=', $today_start)->Where('data_fim', '<', $today_end)->count();
        $concursoTodayCancelCount = Concurso::where('data_fim', '>=', $today_start)->Where('data_fim', '<', $today_end)->where('status', 1)->count();

        $concurso = array(
            "today" => array($concursoTodayCount, $concursoTodayCancelCount),
            "thisweek" => array($concursoThisWeekCount, $concursoThisWeekCancelCount),
            "thismonth" => array($concursoThisMonthCount, $concursoThisMonthCancelCount),
        );

        $terminalAll = Terminal::all()->count();
        $terminalCancel = Terminal::where('status', 1)->count();

        $terminal = array($terminalAll, $terminalCancel);

        return view('homepage', compact('pule', 'premios', 'concurso', 'terminal'));
    }
}
