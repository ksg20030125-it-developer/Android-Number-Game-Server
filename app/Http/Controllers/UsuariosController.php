<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Usuario;
use App\Loja;

class UsuariosController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'checkIfAdmin']);

    }

    public function index()
    {
        if(Auth::user()->super == "S")
            $usuarios = Usuario::orderBy('created_at', 'desc')->get();
        else
            $usuarios = Usuario::where('manager_id', Auth::user()->id)->orderBy('created_at', 'desc')->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function edit($id)
    {
        $usuario = Usuario::find($id);
        $lojas = Loja::orderBy('codigo')->get();
        $managers = Usuario::where('super', 'M')->get();

        if (!empty($usuario)){
            return view('usuarios.form', compact(['usuario', 'lojas', 'managers']));
        } else return back();
    }

    public function create()
    {
        $usuario = new Usuario;
        $lojas = Loja::orderBy('codigo')->get();
        $managers = Usuario::where('super', 'M')->get();

        return view('usuarios.form', compact(['usuario', 'lojas', 'managers']));
    }

    public function insert(Request $request)
    {
        $dadosUsuario = $request->all();
        $this->validate($request,[
            'loja_id' => 'required',
            'login' => 'required|max:30',
            'password' => 'required|max:60',
            'nome' => 'max:60',
            'apelido' => 'max:30',
            'super' => 'max:1',
            'endereco' => 'max:60',
            'bairro' => 'max:45',
            'cidade' => 'max:45',
            'estado' => 'max:20',
            'cep' => 'max:20',
            'telefone' => 'max:20',
            'email' => 'required|max:50',
            'status' => 'required|max:7',
            'showprize'=> 'required'
        ]);

        $dadosUsuario['showprize'] = $dadosUsuario['showprize'] == "1" || $dadosUsuario['showprize'] == 1 ? 1 : 0;
        $dadosUsuario['password'] = bcrypt($dadosUsuario['password']);

        Usuario::create($dadosUsuario);
        alert()->success('Usuário cadastrado!', 'Pronto!');

        return redirect('/usuarios');
    }

    public function update($id)
    {
        $dadosUsuario = request()->all();
        $this->validate(request(),[
            'loja_id' => 'required',
            'login' => 'required|max:30',
            'password' => 'required|max:60',
            'nome' => 'max:60',
            'apelido' => 'max:30',
            'super' => 'max:1',
            'endereco' => 'max:60',
            'bairro' => 'max:45',
            'cidade' => 'max:45',
            'estado' => 'max:20',
            'cep' => 'max:20',
            'telefone' => 'max:20',
            'email' => 'required|max:50',
            'status' => 'required|max:7',
            'showprize'=> 'required'
        ]);

        request()->merge(["showprize" => ($dadosUsuario["showprize"] == "1" || $dadosUsuario["showprize"] == 1 ? 1 : 0)]);

        Usuario::updateOrCreate(
            ['id' => $id],
            request([
                'loja_id',
                'login',
                'password',
                'nome',
                'apelido',
                'super',
                'endereco',
                'bairro',
                'cidade',
                'estado',
                'cep',
                'telefone',
                'email',
                'status',
                'showprize',
                'manager_id'
            ])
        );
        alert()->success('Usuário atualizado!', 'Pronto!');
        return back();
    }

    public function updatePassword(Request $request, $id)
    {
        $dadosUsuario = $request->all();
        $this->validate(request(),[
            'password' => 'required|max:60'
        ]);

        $usuario = Usuario::find($id);
        $usuario->fill([
            'password' => bcrypt($dadosUsuario['password'])
        ])->save();

        alert()->success('Senha atualizada!', 'Pronto!');
        return redirect()->to("/usuarios/$id");
    }

    public function delete($id)
    {
        Usuario::destroy($id);
        alert()->success('Usuário excluído!', 'Pronto!');
        return back();
    }
}
