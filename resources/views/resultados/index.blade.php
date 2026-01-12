@extends('layouts.master')
@section('content')

<div id="title_action" class="page-layout carded full-width">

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
						<div class="h4">Resultados</div>
					</div>
				</div>

			</div>

		</div>
		<!-- / HEADER -->

		<div class="page-content">
			<div class="tab-content">
				<div class="tab-pane fade show active">
					<div class="card p-6">
						<form name="model_form" method="POST" action="/resultados">
							{{ csrf_field() }}
							
							<div class="row">
		                        <div class="col-6">
		                            <div class="form-group form-select">
		                                <label for="nome">Tipo de Aposta</label>
		                                <select class="form-control" name="tipo_aposta_id" onchange="alter(this.value);">
		                                	<option value="1">Seninha</option>
		                                	<option value="2">Quininha</option>
		                                	<option value="3">Lotinha</option>
		                                </select>
		                            </div>
		                        </div>

		                        <div class="col-6">
		                            <div class="form-group form-select">
		                                <label for="nome">Concurso</label>
		                                <select id="seninha" class="form-control" name="concurso">
		                                	@foreach ($concursos_seninha as $concurso)
												<option value={{ $concurso->id }}> Concurso: {{ $concurso->numero_identificacao }} - {{ date('d/m/Y',strtotime($concurso->data_fim) ) }}</option>
											@endforeach
										</select>
										<select id="quininha" hidden="true" disabled class="form-control" name="concurso">
		                                	@foreach ($concursos_quininha as $concurso)
												<option value={{ $concurso->id }}> Concurso: {{ $concurso->numero_identificacao }} - {{ date('d/m/Y',strtotime($concurso->data_fim) ) }}</option>
											@endforeach
		                                </select>
										<select id="lotinha" hidden="true" disabled class="form-control" name="concurso">
		                                	@foreach ($concursos_lotinha as $concurso)
												<option value={{ $concurso->id }}> Concurso: {{ $concurso->numero_identificacao }} - {{ date('d/m/Y',strtotime($concurso->data_fim) ) }}</option>
											@endforeach
		                                </select>
		                            </div>
		                        </div>

		                        <div class="col-12">
		                            <div class="form-group">
		                                <label for="nome">Números</label>
		                                <input type="text" class="form-control" id="numeros" name="numeros" value="">
		                            </div>
		                        </div>

		                        <div class="col-12">
		                            <button type="submit" class="btn btn-light" id="store_btn">
										Cadastrar
									</button>
		                        </div>
		                    </div>
		               	</form>
	               	</div>
	           	</div>
       		</div>
   		</div>
		</div>
	</div>
	<script type="text/javascript" src="assets/js/apps/pules/index.js"></script>
	<script type="text/javascript">
		function alter(id){
			if(id == 2) {
				$('#seninha').attr('hidden',true);
				$('#lotinha').attr('hidden',true);
				$('#quininha').removeAttr('hidden');

				$('#seninha').attr('disabled',true);
				$('#lotinha').attr('disabled',true);
				$('#quininha').removeAttr('disabled');
			}
			else if (id==1) {
				$('#quininha').attr('hidden',true);
				$('#lotinha').attr('hidden',true);
				$('#seninha').removeAttr('hidden');

				$('#quininha').attr('disable',true);
				$('#lotinha').attr('disabled',true);
				$('#seninha').removeAttr('disabled');
			}
			else {
				$('#quininha').attr('hidden',true);
				$('#seninha').attr('hidden',true);
				$('#lotinha').removeAttr('hidden');

				$('#quininha').attr('disable',true);
				$('#seninha').attr('disabled',true);
				$('#lotinha').removeAttr('disabled');
			}
		}
	</script>
</div>
@endsection