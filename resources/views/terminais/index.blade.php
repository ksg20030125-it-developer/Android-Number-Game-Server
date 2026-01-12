@extends('layouts.master')
@section('content')
@foreach($terminais as $terminal)
	<div id="exampleModalLive_{{$terminal->id}}" class="modal fade" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLiveLabel">Excluir tipo de aposta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
				<p>Tem certeza que deseja excluir o terminal <b>{{$terminal->codigo.$terminal->id}}</b>?</p>
			</div>
			<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<form method="POST" action="/terminais/{{ $terminal->id }}" style="margin-bottom:0">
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
						<i class="icon-cellphone-android s-6"></i>
					</div>
					<div class="logo-text">
						<div class="h4">Terminais</div>
						<div class="">Total: {{ count($terminais) }}</div>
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
					<input id="terminais-search-input" type="text" class="form-control" placeholder="Pesquisar" aria-label="Pesquisar" />
				</div>

			</div>
			<!-- / SEARCH -->

			<div class="col-auto">
				<a href="/terminais/cadastrar" class="btn btn-light">Cadastrar</a>
			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content-card">

			<table id="terminais-table" class="table dataTable">
				<thead>
					<tr>
						<th>
							<div class="table-header">
								<span class="column-title">Código</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Usuário</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Status</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Comissão</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Pules</span>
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
					@if (count($terminais) > 0)
						@foreach($terminais as $terminal)
						<tr>
							<td> {{ $terminal->codigo.$terminal->id }} </td>
							<td> {{ $terminal->usuario->login }} </td>
							<td> 
								@php
								switch($terminal->status){
									case 0:
										$classe = 'success';
										$desc = 'Ativo';
										break;
									case 1:
										$classe = 'warning';
										$desc = 'Inativo';
										break;
									case 2:
										$classe = 'primary';
										$desc = 'Teste';
										break;
									case 3:
										$classe = 'danger';
										$desc = 'Cancelado';
										break;
								}
								@endphp
								<span class="badge badge-{{$classe}}">
									{{ $desc }} 
								</span>
							</td>
							<td> {{ $terminal->comissao.' %' }} </td>
							<td> {{ count($terminal->pules) }} </td>
							<td>
								<a href="/terminais/{{ $terminal->id }}" class="btn btn-icon fuse-ripple-ready" title="Editar terminal">
									<i class="icon icon-pencil s-5"></i>
								</a>

								<a data-toggle="modal" data-target="#exampleModalLive_{{$terminal->id}}" class="btn btn-icon fuse-ripple-ready" title="Editar terminal">
									<i class="icon icon-trash s-5" title="Excluir terminal"></i>
								</a>
							</td>
						</tr>
						@endforeach
					@else
							<tr>
								<td colspan="7" class="text-center">
									Não existem terminais registrados
								</td>
							</tr>
						@endif
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/terminais/index.js"></script>
</div>
@endsection