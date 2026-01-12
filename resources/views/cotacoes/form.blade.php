@extends('layouts.master')
@section('content')
<div id="title_action" class="page-layout simple tabbed">
	<!-- HEADER -->
	<div class="page-header bg-secondary text-auto row no-gutters align-items-center justify-content-between p-6">
		
		<div class="row no-gutters align-items-center">
			
			<a href="/cotacoes" class="btn btn-icon mr-4">
				<i class="icon icon-arrow-left"></i>
			</a>

			<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
				<div class="logo-icon mr-3 mt-1">
					<i class="icon-coin s-6"></i>
				</div>
				<div class="logo-text">
					@if (!empty($cotacao->id))
						<div class="h4">Editar cotação</div>
						<div class="">{{$cotacao->tipoAposta->nome." / ".$cotacao->quantidade_numeros }} números</div>
					@else 
						<div class="h4">Cadastrar cotação</div>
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

				<form name="model_form" method="POST" action="/cotacoes/{{$cotacao->id}}">
						@if (!empty($cotacao->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
                            <div class="col-md-4">
								<div class="form-group form-select">
									<label for="tipo_aposta_id" class="form-control-label">Tipo de aposta</label>
									<select class="form-control" id="tipo_aposta_id" name="tipo_aposta_id">
										@if(empty($cotacao->tipoAposta))
											<option value="" >Selecione...</option>
										@endif
										@foreach ($tiposAposta as $tipoAposta)
										<option value="{{ $tipoAposta->id }}">{{ $tipoAposta->nome }}</option>
										@endforeach
									</select>
                                </div>
							</div>

                            <div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="quantidade_numeros" name="quantidade_numeros" value="{{ $cotacao->quantidade_numeros }}">
                                    <label for="quantidade_numeros">Qtde. de números</label>
                                </div>
							</div>
							
							<div class="col-2">
								<div class="form-group">
									<input type="number" class="form-control" id="min_aposta" name="min_aposta" value="{{ $cotacao->min_aposta }}">
									<label for="min_aposta">Aposta mínima</label>
								</div>
							</div>

							<div class="col-2">
								<div class="form-group">
									<input type="number" class="form-control" id="max_aposta" name="max_aposta" value="{{ $cotacao->max_aposta }}">
									<label for="max_aposta">Aposta máxima</label>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-2">
								<div class="form-group">
									<input type="number" class="form-control" id="valor_normal" name="valor_normal" value="{{ $cotacao->valor_normal }}">
									<label for="valor_normal">Valor normal</label>
								</div>
							</div>

							<div class="col-2">
								<div class="form-group">
									<input type="number" class="form-control" id="aceite_normal" name="aceite_normal" value="{{ $cotacao->aceite_normal }}">
									<label for="aceite_normal">Aceite normal</label>
								</div>
							</div>

							<div class="col-2">
								<div class="form-group">
									<input type="number" class="form-control" id="valor_especial" name="valor_especial" value="{{ $cotacao->valor_especial }}">
									<label for="valor_especial">Valor especial</label>
								</div>
							</div>

							<div class="col-2">
								<div class="form-group">
									<input type="number" class="form-control" id="aceite_especial" name="aceite_especial" value="{{ $cotacao->aceite_especial }}">
									<label for="aceite_especial">Aceite especial</label>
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
<script type="text/javascript" src="../assets/js/apps/cotacoes/show.js"></script>
</div>
@endsection