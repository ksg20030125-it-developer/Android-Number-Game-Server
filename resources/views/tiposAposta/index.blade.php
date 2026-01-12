@extends('layouts.master')
@section('content')
@foreach($tiposAposta as $tipoAposta)
	<div id="exampleModalLive_{{$tipoAposta->id}}" class="modal fade" tabindex="-1" role="dialog"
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
				<p>Tem certeza que deseja excluir o tipo de aposta <b>{{$tipoAposta->nome}}</b>?</p>
			</div>
			<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
					<form method="POST" action="/tiposAposta/{{ $tipoAposta->id }}" style="margin-bottom:0">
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
						<i class="icon-cards s-6"></i>
					</div>
					<div class="logo-text">
						<div class="h4">Tipos de aposta</div>
						<div class="">Total: {{ count($tiposAposta) }}</div>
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
					<input id="tiposAposta-search-input" type="text" class="form-control" placeholder="Pesquisar" aria-label="Pesquisar" />
				</div>

			</div>
			<!-- / SEARCH -->

			<div class="col-auto">
				<a href="/tiposAposta/cadastrar" class="btn btn-light">Cadastrar</a>
			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content-card">

			<table id="tiposAposta-table" class="table dataTable">
				<thead>
					<tr>
						<th>
							<div class="table-header">
								<span class="column-title">Nome</span>
							</div>
						</th>

						<th>
							<div class="table-header">
								<span class="column-title">Abreviação</span>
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
								<span class="column-title">Dias da semana</span>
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
					@if (count($tiposAposta) > 0)
						@foreach($tiposAposta as $tipoAposta)
						<tr>
							<td> {{ $tipoAposta->nome }} </td>
							<td> {{ $tipoAposta->abreviacao }} </td>
							<td> {{ date('H:i:s', strtotime($tipoAposta->encerramento)) }} </td>
							<td> {{ date('H:i:s', strtotime($tipoAposta->apuracao)) }} </td>
							<td> 
								@php
								$arrDia = array();
								if ($tipoAposta->domingo) $arrDia[] = 'Dom';
								if ($tipoAposta->segunda) $arrDia[] = 'Seg';
								if ($tipoAposta->terca) $arrDia[] = 'Ter';
								if ($tipoAposta->quarta) $arrDia[] = 'Qua';
								if ($tipoAposta->quinta) $arrDia[] = 'Qui';
								if ($tipoAposta->sexta) $arrDia[] = 'Sex';
								if ($tipoAposta->sabado) $arrDia[] = 'Sáb';
								@endphp
								{{ implode(' / ', $arrDia) }}
							</td>
							<td>
								<a href="/tiposAposta/{{ $tipoAposta->id }}" class="btn btn-icon fuse-ripple-ready" title="Editar tipoAposta">
									<i class="icon icon-pencil s-5"></i>
								</a>

								<a data-toggle="modal" data-target="#exampleModalLive_{{$tipoAposta->id}}" class="btn btn-icon fuse-ripple-ready" title="Editar tipoAposta">
									<i class="icon icon-trash s-5" title="Excluir tipoAposta"></i>
								</a>
							</td>
						</tr>
						@endforeach
					@else
							<tr>
								<td colspan="7" class="text-center">
									Não existem tipos de aposta registrados
								</td>
							</tr>
						@endif
				</tbody>
			</table>
		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/tiposAposta/index.js"></script>
</div>
@endsection