@extends('layouts.master')
@section('content')
<div id="title_action" class="page-layout simple tabbed">
	<!-- HEADER -->
	<div class="page-header bg-secondary text-auto row no-gutters align-items-center justify-content-between p-6">
		
		<div class="row no-gutters align-items-center">
			
			<a href="/terminais" class="btn btn-icon mr-4">
				<i class="icon icon-arrow-left"></i>
			</a>

			<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
				<div class="logo-icon mr-3 mt-1">
					<i class="icon-cellphone-android s-6"></i>
				</div>
				<div class="logo-text">
					@if (!empty($terminal->id))
						<div class="h4">Editar terminal</div>
						<div class="">{{ $terminal->usuario->login." / ".$terminal->codigo.$terminal->id }}</div>
					@else 
						<div class="h4">Cadastrar terminal</div>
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

				<form name="model_form" method="POST" action="/terminais/{{$terminal->id}}">
						@if (!empty($terminal->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
                            <div class="col-md-4">
								<div class="form-group form-select">
									<label for="usuario_id" class="form-control-label">Usuário</label>
									<select class="form-control" id="usuario_id" name="usuario_id">
										@if(empty($terminal->usuario))
											<option value="" >Selecione...</option>
										@endif
										@foreach ($usuarios as $usuario)
											@if ($usuario->super != 'S' and (sizeof($usuario->terminais) == 0) || $terminal->usuario_id == $usuario->id)
												<option value="{{ $usuario->id }}">{{ $usuario->login }}</option>
											@endif
										@endforeach
									</select>
                                </div>
							</div>

							 <div class="col-2">
                                <div class="form-group form-select">
                                    <label for="status" class="form-control-label">Status</label>
									<select class="form-control" id="status" name="status">
										@if(empty($terminal->status))
											<option value="" selected>Selecione...</option>
										@endif
										<option value="0" {{($terminal->status == 0) ? 'selected' : ''}}>Ativo</option>
										<option value="1" {{($terminal->status == 1) ? 'selected' : ''}}>Inativo</option>
										<option value="2" {{($terminal->status == 2) ? 'selected' : ''}}>Teste</option>
										<option value="3" {{($terminal->status == 3) ? 'selected' : ''}}>Cancelado</option>
									</select>
                                </div>
							</div>
							
                            <div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="codigo" name="codigo" value="{{ $terminal->codigo }}">
                                    <label for="codigo">Código</label>
                                </div>
                            </div>
                           
							<div class="col-2">
								<div class="form-group">
									<input type="number" max="100" class="form-control" id="comissao" name="comissao" value="{{ $terminal->comissao }}">
									<label for="comissao">Comissão %</label>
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
<script type="text/javascript" src="../assets/js/apps/terminais/show.js"></script>
</div>
@endsection