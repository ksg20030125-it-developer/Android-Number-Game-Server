@extends('layouts.master')
@section('content')

<div id="title_action" class="page-layout carded full-width" style="overflow:auto;">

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
						<div class="h4">Relatórios</div>
					</div>
				</div>

			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content">
			<div class="tab-content">
				<div class="tab-pane fade show active">
					<div class="card p-6">
						<form name="model_form" method="POST" action="/movimentacoes">
							{{ csrf_field() }}
							
							<div class="row">
		                        <div class="col-md-6">
		                            <div class="form-group">
		                                <label for="nome">Data Inicial</label>
		                                <input type="date" class="form-control" name="dt_inicio" value="{{$dt_inicial}}">
		                            </div>
		                        </div>

		                        <div class="col-md-6">
		                            <div class="form-group ">
		                                <label for="nome">Data Final</label>
		                                <input type="date" class="form-control" name="dt_fim" value="{{$dt_fim}}">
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
		   </div>
		   <br>		   
		   @if(!empty($relatorio))
		   <div class="page-content">
			<div class="tab-content">
				<div class="tab-pane fade show active">
					<div class="card p-6">
						<div class="row">
							<div class="col-md-3">
								<h6 style="font-weight: bold;">Arrecadado: R$  {{ (empty($relatorio[0]->total) ? "0,00" : floor((float)$relatorio[0]->total * 100) / 100 ) }} </h6>
							</div>
							<div class="col-md-3">
								<h6 style="font-weight: bold;">Comissões: R$  {{ (empty($total_comissoes) ? "0,00" : floor((float)$total_comissoes * 100) / 100) }} </h6>
							</div>
							<div class="col-md-3">
								<h6 style="font-weight: bold;">Prêmios: R$  {{ (empty($premios) ? "0,00" : floor((float)$premios[0]->premios * 100) / 100 ) }} </h6>
							</div>
							<div class="col-md-3">
								<h6 style="font-weight: bold;">A receber: R$  {{ (empty($relatorio[0]->total)) ? "0,00" : (floor((float)$relatorio[0]->total * 100) / 100 -  floor((float)$total_comissoes * 100) / 100 - floor((float)$premios[0]->premios * 100) / 100 ) }} </h6>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12" style="overflow:auto;">
								<table class="table table-striped">
  									<thead class="thead-dark">
										<tr>
											<th  scope="col">Apelido</th>
											<th  scope="col">Arrecadado</th>
											<th  scope="col">Premiado</th>
											<th  scope="col">Comissão</th>
											<th  scope="col">Lucro</th>
										</tr>
									</thead>
									<tbody>
										@foreach ($comissoes as $item)
										<tr>
											<td>{{ $item->apelido }}</td>
											<td>R$ {{ floor((float) $item->total * 100) / 100 }}</td>
											<td>R$ {{ floor((float) $item->premios * 100) / 100 }}</td>
											<td>R$ {{ floor((float) $item->comissao * 100) / 100 }}</td>
											<td>R$ {{ floor((float) $item->total * 100) / 100 - floor((float) $item->comissao * 100) / 100 - floor((float) $item->premios * 100) / 100 }}</td>
										</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
	               	</div>
	           	</div>
       		</div>
		   </div>
		   @endif
		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/pules/index.js"></script>
	<script type="text/javascript">
		function alter(id){
			if(id == 2){
				$('#seninha').attr('hidden',true);
				$('#quininha').removeAttr('hidden');

				$('#seninha').attr('disabled',true);
				$('#quininha').removeAttr('disabled');
			}else{
				$('#quininha').attr('hidden',true);
				$('#seninha').removeAttr('hidden');

				$('#quininha').attr('disable',true);
				$('#seninha').removeAttr('disable');
			}
		}
	</script>
</div>
@endsection