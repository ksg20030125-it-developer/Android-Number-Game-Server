@extends('layouts.master')
@section('content')
@foreach($lojas as $loja)
	<div id="exampleModalLive_{{$loja->id}}" class="modal fade" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLiveLabel">Excluir loja</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
					@if (count($loja->usuarios) > 0)
					  Os seguinte usuários já pertecem a esta loja:
					  @foreach ($loja->usuarios as $usuario)
						  {{$usuario->login}}
					  @endforeach
					@else
						<p>Tem certeza que deseja excluir o usuário <b>{{$loja->login}}</b>?</p>
					@endif
			</div>
			<div class="modal-footer">
					@if (count($loja->usuarios) == 0)
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
						<form method="POST" action="/lojas/{{ $loja->id }}" style="margin-bottom:0">
							{{ csrf_field() }}
							<input type="hidden" name="_method" value="DELETE">
							<button type="submit" class="btn btn-primary">Excluir</button>
						</form>
					@else
						<button type="button" class="btn btn-secondary" data-dismiss="modal">OK</button>
					@endif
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
						<i class="icon-store s-6"></i>
					</div>
					<div class="logo-text">
						<div class="h4">Lojas</div>
						<div class="">Total: {{ count($lojas) }}</div>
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
					<input id="lojas-search-input" type="text" class="form-control" placeholder="Pesquisar" aria-label="Pesquisar" />
				</div>

			</div>
			<!-- / SEARCH -->

			<div class="col-auto">
				<a href="/lojas/cadastrar" class="btn btn-light">Cadastrar</a>
			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content-card">

			<table id="lojas-table" class="table dataTable">
				<thead>
					<tr>
						<th>
							<div class="table-header">
								<span class="column-title">Código</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Nome</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Apelido</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Usuários</span>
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
					@if (count($lojas) > 0)
						@foreach($lojas as $loja)
						<tr>
							<td> {{ $loja->codigo }} </td>
							<td> {{ $loja->nome }} </td>
							<td> {{ $loja->apelido }} </td>
							<td> {{ count($loja->usuarios) }} </td>
							<td>
								<a href="/lojas/{{ $loja->id }}" class="btn btn-icon fuse-ripple-ready" title="Editar loja">
									<i class="icon icon-pencil s-5"></i>
								</a>

								<a data-toggle="modal" data-target="#exampleModalLive_{{$loja->id}}" class="btn btn-icon fuse-ripple-ready" title="Editar loja">
									<i class="icon icon-trash s-5" title="Excluir loja"></i>
								</a>
							</td>
						</tr>
						@endforeach
					@else
							<tr>
								<td colspan="7" class="text-center">
									Não existem lojas registradas
								</td>
							</tr>
						@endif
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/lojas/index.js"></script>
</div>
@endsection