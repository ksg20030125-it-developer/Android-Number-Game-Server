<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:api')->get('/user', function (Request $request) {
//     return $request->user();
// });

Auth::routes();

Route::post('/login-app', 'ApiController@validarOperador');
Route::post('/cotacoes', 'ApiController@getAllCotacoes');
Route::post('/cotacoes_all', 'ApiController@getAllCotacoesTela');
Route::post('/concursos', 'ApiController@getAllConcursos');
Route::post('/concurso/resultado', 'ApiController@resultadoConcurso');
Route::post('/bilhete/create', 'ApiController@createPule');
Route::post('/bilhete/get', 'ApiController@getPule');
Route::post('/bilhete/get-repetir', 'ApiController@getPuleRepetir');
Route::post('/bilhete/get-carrinho', 'ApiController@getPules');
Route::post('/bilhete/cancelar', 'ApiController@cancelarPule');
Route::post('/bilhete/pagar', 'ApiController@pagarPule');
Route::post('/bilhete/obterMovimentacoes', 'ApiController@obterMovimentacoes');
Route::post('/bilhete/obterHistoricos', 'ApiController@obterHistoricos');
Route::post('/erro/informar', 'ApiController@informarErro');
Route::post('/lote/create', 'ApiController@createLote');