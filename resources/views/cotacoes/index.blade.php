@extends('layouts.master')
@section('content')
@foreach($cotacoes as $cotacao)
	<div id="exampleModalLive_{{$cotacao->id}}" class="modal fade" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLiveLabel">Excluir cotação</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
				<p>Tem certeza que deseja excluir a cotação <b>{{$cotacao->tipoAposta->nome." de ".$cotacao->quantidade_numeros }} números</b>?</p>
			</div>
			<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<form method="POST" action="/cotacoes/{{ $cotacao->id }}" style="margin-bottom:0">
						{{ csrf_field() }}
						<input type="hidden" name="_method" value="DELETE">
						<button type="submit" class="btn btn-primary">Excluir</button>
					</form>
				</div>
			</div>
		</div>
	</div>
@endforeach
<div id="title_action" class="page-layout carded full-width">

	<div class="top-bg bg-secondary"></div>

	<div class="page-content-wrapper">

		<!-- HEADER -->
		<div class="page-header light-fg row no-gutters align-items-center justify-content-between">

			<!-- APP TITLE -->
			<div class="col-12 col-sm">

				<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
					<div class="logo-icon mr-3 mt-1">
						<i class="icon-coin s-6"></i>
					</div>
					<div class="logo-text">
						<div class="h4">Cotações</div>
						<div class="">Total: {{ count($cotacoes) }}</div>
					</div>
				</div>

			</div>
			<!-- / APP TITLE -->

			<!-- SEARCH -->
			<div class="col search-wrapper px-2">

				<div class="input-group">
					<span class="input-group-btn">
						<button type="button" class="btn btn-icon">
							<i class="icon icon-magnify"></i>
						</button>
					</span>
					<input id="cotacoes-search-input" type="text" class="form-control" placeholder="Pesquisar" aria-label="Pesquisar" />
				</div>

			</div>
			<!-- / SEARCH -->

			<div class="col-auto">
				<a href="/cotacoes/cadastrar" class="btn btn-light">Cadastrar</a>
			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content-card">

			<table id="cotacoes-table" class="table dataTable">
				<thead>
					<tr>
						<th>
							<div class="table-header">
								<span class="column-title">Tipo de aposta</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Qtde. de números</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Normal</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Especial</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Aposta</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Ações</span>
							</div>
						</th>

					</tr>
				</thead>

				<tbody>
					@if (count($cotacoes) > 0)
						@foreach($cotacoes as $cotacao)
						<tr>
							<td> {{ $cotacao->tipoAposta->nome }} </td>
							<td> {{ $cotacao->quantidade_numeros }} </td>
							<td> Valor: {{ $cotacao->valor_normal }} / Aceite: {{ $cotacao->aceite_normal }}</td>
							<td> Valor: {{ $cotacao->valor_especial }} / Aceite: {{ $cotacao->aceite_especial }}</td>
							<td> Min: {{ $cotacao->min_aposta }} / Máx: {{ $cotacao->max_aposta }}</td>
							<td>
								<a href="/cotacoes/{{ $cotacao->id }}" class="btn btn-icon fuse-ripple-ready" title="Editar cotação">
									<i class="icon icon-pencil s-5"></i>
								</a>

								<a data-toggle="modal" data-target="#exampleModalLive_{{$cotacao->id}}" class="btn btn-icon fuse-ripple-ready" title="Editar cotacao">
									<i class="icon icon-trash s-5" title="Excluir cotação"></i>
								</a>
							</td>
						</tr>
						@endforeach
					@else
							<tr>
								<td colspan="7" class="text-center">
									Não existem cotações registradas
								</td>
							</tr>
						@endif
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/cotacoes/index.js"></script>
</div>
@endsection