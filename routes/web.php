<?php
Auth::routes();

Route::get('/', function(){
    return redirect('/home');
});

Route::get('/logout', function(){   
    Auth::logout();
    return redirect('/login');
});

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/usuarios', 'UsuariosController@index');
Route::get('/usuarios/cadastrar', 'UsuariosController@create');
Route::get('/usuarios/{id}', 'UsuariosController@edit');
Route::post('/usuarios/', 'UsuariosController@insert');
Route::patch('/usuarios/{id}', 'UsuariosController@update');
Route::patch('/usuarios/{id}/alterarSenha', 'UsuariosController@updatePassword');
Route::delete('/usuarios/{id}', 'UsuariosController@delete');

Route::get('/terminais', 'TerminaisController@index');
Route::get('/terminais/cadastrar', 'TerminaisController@create');
Route::get('/terminais/{id}', 'TerminaisController@edit');
Route::post('/terminais/', 'TerminaisController@insert');
Route::patch('/terminais/{id}', 'TerminaisController@update');
Route::delete('/terminais/{id}', 'TerminaisController@delete');

Route::get('/tiposAposta', 'TiposApostaController@index');
Route::get('/tiposAposta/cadastrar', 'TiposApostaController@create');
Route::get('/tiposAposta/{id}', 'TiposApostaController@edit');
Route::post('/tiposAposta/', 'TiposApostaController@insert');
Route::patch('/tiposAposta/{id}', 'TiposApostaController@update');
Route::delete('/tiposAposta/{id}', 'TiposApostaController@delete');

Route::get('/concursos', 'ConcursosController@index');
Route::get('/concursos/cadastrar', 'ConcursosController@create');
Route::get('/concursos/{id}', 'ConcursosController@edit');
Route::post('/concursos/', 'ConcursosController@insert');
Route::patch('/concursos/{id}', 'ConcursosController@update');
Route::delete('/concursos/{id}', 'ConcursosController@delete');

Route::get('/cotacoes', 'CotacoesController@index');
Route::get('/cotacoes/cadastrar', 'CotacoesController@create');
Route::get('/cotacoes/{id}', 'CotacoesController@edit');
Route::post('/cotacoes/', 'CotacoesController@insert');
Route::patch('/cotacoes/{id}', 'CotacoesController@update');
Route::delete('/cotacoes/{id}', 'CotacoesController@delete');

Route::get('/pules', 'PulesController@index');
Route::post('/pules', 'PulesController@list');
// Route::get('/pules/cadastrar', 'PulesController@create');
 Route::get('/pules/{id}', 'PulesController@buscar');
//Route::post('/pules/buscar', 'PulesController@buscar');
Route::patch('/pules/{id}', 'PulesController@update');
Route::delete('/pules/{id}', 'PulesController@delete');

Route::get('/programas', 'ProgramasController@index');
Route::get('/programas/cadastrar', 'ProgramasController@create');
Route::get('/programas/{id}', 'ProgramasController@edit');
Route::post('/programas/', 'ProgramasController@insert');
Route::patch('/programas/{id}', 'ProgramasController@update');
Route::delete('/programas/{id}', 'ProgramasController@delete');

Route::get('/mensagens', 'MensagensController@index');
Route::get('/mensagens/cadastrar', 'MensagensController@create');
Route::get('/mensagens/{id}', 'MensagensController@edit');
Route::post('/mensagens/', 'MensagensController@insert');
Route::patch('/mensagens/{id}', 'MensagensController@update');
Route::delete('/mensagens/{id}', 'MensagensController@delete');

Route::get('/lojas', 'LojasController@index');
Route::get('/lojas/cadastrar', 'LojasController@create');
Route::get('/lojas/{id}', 'LojasController@edit');
Route::post('/lojas/', 'LojasController@insert');
Route::patch('/lojas/{id}', 'LojasController@update');
Route::delete('/lojas/{id}', 'LojasController@delete');

Route::get('/resultados', 'ResultadoController@index');
Route::post('/resultados', 'ResultadoController@insert');

Route::get('/movimentacoes', 'RelatorioController@index');
Route::post('/movimentacoes', 'RelatorioController@movimentacoes');


Route::get('/ticket/{id}', 'TicketController@view');