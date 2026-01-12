@extends('layouts.master')
@section('content')
@foreach($concursos as $concurso)
	<div id="exampleModalLive_{{$concurso->id}}" class="modal fade" tabindex="-1" role="dialog"
				aria-labelledby="exampleModalLiveLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLiveLabel">Excluir concurso</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">×</span>
					</button>
				</div>
				<div class="modal-body">
				<p>Tem certeza que deseja excluir o concurso <b>{{$concurso->tipoAposta->nome." / ".$concurso->numero_identificacao}}</b>?</p>
			</div>
			<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<form method="POST" action="/concursos/{{ $concurso->id }}" style="margin-bottom:0">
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
						<i class="icon-trophy-variant-outline s-6"></i>
					</div>
					<div class="logo-text">
						<div class="h4">Concursos</div>
						<div class="">Total: {{ count($concursos) }}</div>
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
					<input id="concursos-search-input" type="text" class="form-control" placeholder="Pesquisar" aria-label="Pesquisar" />
				</div>

			</div>
			<!-- / SEARCH -->

			<div class="col-auto">
				<a href="/concursos/cadastrar" class="btn btn-light">Cadastrar</a>
			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content-card">

			<table id="concursos-table" class="table dataTable">
				<thead>
					<tr>
						<th>
							<div class="table-header">
								<span class="column-title">Número</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Tipo de aposta</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Encerramento</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Apuração</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Status</span>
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
					@if (count($concursos) > 0)
						@foreach($concursos as $concurso)
						<tr>
							<td> {{ $concurso->numero_identificacao }} </td>
							<td> {{ $concurso->tipoAposta->nome }} </td>
							<td> {{ date('d/m/Y', strtotime($concurso->data_fim)).' '.date('H:i', strtotime($concurso->tipoAposta->encerramento)) }} </td>
							<td> {{ date('d/m/Y', strtotime($concurso->data_fim)).' '.date('H:i', strtotime($concurso->tipoAposta->apuracao)) }} </td>
							<td> 
								@php
								switch($concurso->status){
									case 0:
										$classe = 'success';
										$desc = 'Ativo';
										break;
									case 1:
										$classe = 'warning';
										$desc = 'Inativo';
										break;
								}
								@endphp
								<span class="badge badge-{{$classe}}">
									{{ $desc }} 
								</span>
							</td>
							<td>
								<a href="/concursos/{{ $concurso->id }}" class="btn btn-icon fuse-ripple-ready" title="Editar concurso">
									<i class="icon icon-pencil s-5"></i>
								</a>

								<a data-toggle="modal" data-target="#exampleModalLive_{{$concurso->id}}" class="btn btn-icon fuse-ripple-ready" title="Editar concurso">
									<i class="icon icon-trash s-5" title="Excluir concurso"></i>
								</a>
							</td>
						</tr>
						@endforeach
					@else
							<tr>
								<td colspan="7" class="text-center">
									Não existem concursos registrados
								</td>
							</tr>
						@endif
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/concursos/index.js"></script>
</div>
@endsection