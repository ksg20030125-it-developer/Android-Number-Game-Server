@extends('layouts.master')
@section('content')
@foreach($pules as $pule)
	<div id="exampleModalLive_{{$pule->id}}" class="modal fade" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLiveLabel">Excluir pule</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
				<p>Tem certeza que deseja excluir o pule <b>{{$pule->id}}</b>?</p>
			</div>
			<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<form method="POST" action="/pules/{{ $pule->id }}" style="margin-bottom:0">
						{{ csrf_field() }}
						<input type="hidden" name="_method" value="DELETE">
						<button type="submit" class="btn btn-primary">Excluir</button>
					</form>
				</div>
			</div>
		</div>
	</div>
@endforeach
<div id="title_action" class="page-layout carded full-width" style="overflow: auto;">

	<div class="top-bg bg-secondary"></div>

	<div class="page-content-wrapper">

		<!-- HEADER -->
		<div class="page-header light-fg row no-gutters align-items-center justify-content-between">

			<!-- APP TITLE -->
			<div class="col-12 col-sm">

				<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
					<div class="logo-icon mr-3 mt-1">
						<i class="icon-ticket-star s-6"></i>
					</div>
					<div class="logo-text">
						<div class="h4">Pules</div>
					</div>
				</div>

			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content">
			<div class="tab-content">
				<div class="tab-pane fade show active">
					<div class="card p-6">
						<form name="model_form" method="POST" action="/pules">
							{{ csrf_field() }}
							
							<div class="row">
		                        <div class="col-md-3">
		                            <div class="form-group">
		                                <label for="nome">Data Inicial</label>
		                                <input type="date" class="form-control" name="dt_inicial" value="{{$dt_inicial}}">
		                            </div>
		                        </div>

		                        <div class="col-md-3">
		                            <div class="form-group ">
		                                <label for="nome">Data Final</label>
		                                <input type="date" class="form-control" name="dt_fim" value="{{$dt_fim}}">
		                            </div>
								</div>

		                        <div class="col-md-3">
		                            <div class="form-group ">
		                                <label for="nome">Terminais</label>
										<select class="form-control" name="terminal_id" style="height: 34px;">
											<option value="">Todo Terminais</option>
											@foreach($terminais as $terminal)
												<option value="{{$terminal->id}}" {{ $terminal->id==$terminal_id ? "selected" : "" }}>{{ $terminal->usuario->login }}</option>
											@endforeach
										</select>
		                            </div>
								</div>

								<div class="col-md-3">
									<div class="form-group ">
										<label for="nome">Código da Pule</label>
										<input type="text" class="form-control" id="codigo" name="codigo" value="{{ $codigo }}">
									</div>
								</div>
							</div>	
							<div class="row">
		                        <div class="col-3">
		                            <button type="submit" class="btn btn-light" id="store_btn">
										Filtrar
									</button>
		                        </div>
		                    </div>
		               	</form>
	               	</div>
	           	</div>
       		</div>
			<div class="tab-content">
				<div class="tab-pane fade show active">
					<div class="card p-6" style="height: calc(100vh - 418px); overflow-y:auto;">
						<table id="usuarios-table" class="table dataTable">
							<thead>
								<tr>
									<th>
										<div class="table-header">
											<span class="column-title">ID</span>
										</div>
									</th>

									<th>
										<div class="table-header">
											<span class="column-title">Tipo de aposta</span>
										</div>
									</th>

									<th>
										<div class="table-header">
											<span class="column-title">Código</span>
										</div>
									</th>

									<th>
										<div class="table-header">
											<span class="column-title">Apelido</span>
										</div>
									</th>

									<th>
										<div class="table-header">
											<span class="column-title">Numeros</span>
										</div>
									</th>

									<th>
										<div class="table-header">
											<span class="column-title">Concurso</span>
										</div>
									</th>

									<th>
										<div class="table-header">
											<span class="column-title">Cotacao</span>
										</div>
									</th>

									<th>
										<div class="table-header">
											<span class="column-title">Açao</span>
										</div>
									</th>

								</tr>
							</thead>

							<tbody>
								@if (count($pules) > 0)
									@foreach($pules as $pule)
									@php
									switch($pule->tipo_aposta_id){
										case '1':
											$tipo_aposta = 'Seninha';
											break;
										case '2':
											$tipo_aposta = 'Quininha';
											break;
										case '3':
											$tipo_aposta = 'Lotinha';
											break;
									}
									$dias = array('0' => 'DOM', '1' => 'SEG', '2' => 'TER',
                    					'3' => 'QUA', '4' => 'QUI', '5' => 'SEX', '6' => 'SAB');
									$dayofweek = date('w', strtotime($pule->data_fim));
									$temp = explode("-",$pule->data_fim);
									$dia_formatado = $dias[$dayofweek].", ".$temp[2]."/".$temp[1];
									@endphp
									<tr>
										<td> {{ $pule->id }} </td>
										<td> {{ $tipo_aposta }} </td>
										<td> {{ $pule->codigo }} </td>
										<td> {{ $pule->login }} </td>
										<td style="word-break: break-word;"> {{ $pule->numeros }} </td>
										<td> {{ "Concurso nº ".$pule->numero_identificacao." | ".$dia_formatado }} </td>
										<td> {{ $pule->quantidade_numeros." números | R$ ".$pule->valor_normal }} </td>
										<td>
											<a href="/pules/{{ $pule->id }}" class="btn btn-icon fuse-ripple-ready" title="Ver pule">
												<i class="icon icon-pencil s-5"></i>
											</a>

											<a data-toggle="modal" data-target="#exampleModalLive_{{$pule->id}}" class="btn btn-icon fuse-ripple-ready" title="Excluir pule">
												<i class="icon icon-trash s-5" title="Excluir pule"></i>
											</a>
										</td>
									</tr>
									@endforeach
									@else
										<tr>
											<td colspan="8" class="text-center">
												Não existem matrículas registradas
											</td>
										</tr>
									@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
   		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/pules/index.js"></script>
</div>
@endsection