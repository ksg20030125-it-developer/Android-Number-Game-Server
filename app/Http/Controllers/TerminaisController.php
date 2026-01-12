<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Terminal;
use App\Usuario;
use Illuminate\Support\Facades\Auth;

class TerminaisController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index()
    {
        if(Auth::user()->super == "S")
            $terminais = Terminal::orderBy('created_at', 'desc')->get();
        else {
            $usuariosIds = Usuario::where('manager_id', Auth::user()->id)->pluck('id')->toArray();
            $terminais = Terminal::whereIn('usuario_id', $usuariosIds)->orderBy('created_at', 'desc')->get();
        }

    	return view('terminais.index', compact('terminais'));
    }

    public function edit($id)
    {
        $terminal = Terminal::find($id);
        if(Auth::user()->super != "S")
            $usuarios = Usuario::where('manager_id', Auth::user()->id)->orderBy('login')->get();
        else
            $usuarios = Usuario::orderBy('login')->get();

        if (!empty($terminal)){
            return view('terminais.form', compact(['terminal', 'usuarios']));
        } else return back();
    }

    public function create()
    {
        $terminal = new Terminal;
        if(Auth::user()->super != "S")
            $usuarios = Usuario::where('manager_id', Auth::user()->id)->orderBy('login')->get();
        else
            $usuarios = Usuario::orderBy('login')->get();

    	return view('terminais.form', compact(['terminal', 'usuarios']));
    }

    public function insert(Request $request)
    {
        $dadosTerminal = $request->all();
        $this->validate($request,[
            'codigo' => 'required|max:30',
            'usuario_id' => 'required',
            'status' => 'required|max:9',
            'comissao' => 'required|max:100'
        ]);

        Terminal::create($dadosTerminal);
        alert()->success('Terminal inserido!', 'Pronto!');
        return redirect('/terminais');
    }

    public function update($id)
    {
        $this->validate(request(),[
            'codigo' => 'required|max:30',
            'usuario_id' => 'required',
            'status' => 'required|max:9',
            'comissao' => 'required|max:100'
        ]);

        Terminal::updateOrCreate(
            ['id' => $id],
            request([
                'codigo',
                'usuario_id',
                'status',
                'comissao'
            ])
        );
        alert()->success('Terminal atualizado!', 'Pronto!');
        return back();
    }

    public function delete($id)
    {
        Terminal::destroy($id);
        alert()->success('Terminal excluído!', 'Pronto!');
        return back();
    }
}
