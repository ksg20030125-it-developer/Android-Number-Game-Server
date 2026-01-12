<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Pule;
use App\Concurso;
use App\Cotacao;
use App\Terminal;
use App\Usuario;
use App\Numero;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function __construct()
    {
    }

    public function index()
    {
    	return back(); 
    }

    public function view($id)
    {
    	if(is_numeric($id)){
        	$pule = Pule::where('codigo', '=', $id)->first();
            $resultNumbers = Numero::where('id_pule', 0)->where('id_concurso', $pule->id_concurso_id)->get();
            $seller = Usuario::where('id', $pule->created_by)->first();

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
                $maxNumber = 60;
            }else if($cotacao->tipo_aposta_id == 2){
                $tipo_aposta = "Quininha";
                $maxNumber = 80;
            }else if($cotacao->tipo_aposta_id == 3){
                $tipo_aposta = "Lotinha";
                $maxNumber = 25;
            }

            $numbers = [];
            foreach($pule->numeros()->get() as $number) {
                $numbers[] = $number->numero;
            }
            $rNumbers = [];
            foreach($resultNumbers as $number) {
                $rNumbers[] = $number->numero;
            }
            sort($numbers);
            sort($rNumbers);

            $pule->strNumeros = implode(", ", $numbers);
            $pule->numeros = $numbers;
            $pule->strResultNumbers = implode(", ", $rNumbers);
            $pule->resultNumbers = $rNumbers;

            $premio = $cotacao->valor_normal * $pule->valor;

        	$dados = array('status' => $status, 'tipo_aposta' => $tipo_aposta, 'premio' => $premio, 'maxNumber' => $maxNumber, 'seller' => $seller->nome);
        	
            return view('ticket.form', compact(['pule', 'concurso', 'cotacao', 'dados']));
		}
    }
}
