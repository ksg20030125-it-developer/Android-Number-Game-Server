@extends('layouts.master')
@section('content')
<div id="title_action" class="page-layout simple tabbed">
	<!-- HEADER -->
	<div class="page-header bg-secondary text-auto row no-gutters align-items-center justify-content-between p-6">
		
		<div class="row no-gutters align-items-center">
			
			<a href="/concursos" class="btn btn-icon mr-4">
				<i class="icon icon-arrow-left"></i>
			</a>

			<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
				<div class="logo-icon mr-3 mt-1">
					<i class="icon-trophy-variant-outline s-6"></i>
				</div>
				<div class="logo-text">
					@if (!empty($concurso->id))
						<div class="h4">Editar concurso</div>
						<div class="">{{ $concurso->tipoAposta->nome." / ".$concurso->numero_identificacao }}</div>
					@else 
						<div class="h4">Cadastrar concurso</div>
					@endif
				</div>
			</div>
		</div>
		
		<button type="submit" class="btn btn-light" id="store_btn">
			Salvar
		</button>
		
	</div>
	<!-- / HEADER -->

	<div class="page-content">

		<div class="tab-content">

			<div class="tab-pane fade show active">

				<div class="card p-6">

				<form name="model_form" method="POST" action="/concursos/{{$concurso->id}}">
						@if (!empty($concurso->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
                            <div class="col-md-2">
								<div class="form-group form-select">
									<label for="tipo_aposta_id" class="form-control-label">Tipo de aposta</label>
									<select class="form-control" id="tipo_aposta_id" name="tipo_aposta_id">
										@if(empty($concurso->tipoAposta))
											<option value="" >Selecione...</option>
										@endif
										@foreach ($tiposAposta as $tipoAposta)
										<option value="{{ $tipoAposta->id }}">{{ $tipoAposta->nome }}</option>
										@endforeach
									</select>
                                </div>
							</div>

							 <div class="col-2">
                                <div class="form-group form-select">
                                    <label for="status" class="form-control-label">Status</label>
									<select class="form-control" id="status" name="status">
										@if(empty($concurso->status))
											<option value="" selected>Selecione...</option>
										@endif
										<option value="0" {{($concurso->status == 0) ? 'selected' : ''}}>Ativo</option>
										<option value="1" {{($concurso->status == 1) ? 'selected' : ''}}>Inativo</option>
									</select>
                                </div>
							</div>
							
                            <div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="numero_identificacao" name="numero_identificacao" value="{{ $concurso->numero_identificacao }}">
										<label for="numero_identificacao">Código</label>
                                </div>
                            </div>
                           
							<div class="col-2">
								<div class="form-group">
									<input type="date" class="form-control" id="data_fim" name="data_fim" value="{{ $concurso->data_fim }}">
									<label for="data_fim">Encerramento</label>
								</div>
							</div>
							
						</div>
							
                        @include('layouts.errors')

					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	var btnStore = document.getElementById('store_btn');
	btnStore.addEventListener('click', function(){
		document.model_form.submit();
	});
</script>
<script type="text/javascript" src="../assets/js/apps/concursos/show.js"></script>
</div>
@endsection