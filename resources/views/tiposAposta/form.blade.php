@extends('layouts.master')
@section('content')
<div id="title_action" class="page-layout simple tabbed">
	<!-- HEADER -->
	<div class="page-header bg-secondary text-auto row no-gutters align-items-center justify-content-between p-6">
		
		<div class="row no-gutters align-items-center">
			
			<a href="/tiposAposta" class="btn btn-icon mr-4">
				<i class="icon icon-arrow-left"></i>
			</a>

			<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
				<div class="logo-icon mr-3 mt-1">
					<i class="icon-cards s-6"></i>
				</div>
				<div class="logo-text">
					@if (!empty($tipoAposta->id))
						<div class="h4">Editar tipo de aposta</div>
						<div class="">{{ $tipoAposta->nome }}</div>
					@else 
						<div class="h4">Cadastrar tipo de aposta</div>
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

				<form name="model_form" method="POST" action="/tiposAposta/{{$tipoAposta->id}}">
						@if (!empty($tipoAposta->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="nome" name="nome" value="{{ $tipoAposta->nome }}">
                                    <label for="nome">Nome</label>
                                </div>
                            </div>
                           
							<div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="abreviacao" name="abreviacao" value="{{ $tipoAposta->abreviacao }}">
                                    <label for="abreviacao">Abreviação</label>
                                </div>
							</div>
							
							<div class="col-2">
                                <div class="form-group">
                                    <input type="time" class="form-control" id="encerramento" name="encerramento" value="{{ $tipoAposta->encerramento }}">
                                    <label for="encerramento">Encerrammento</label>
                                </div>
							</div>
							
							<div class="col-2">
                                <div class="form-group">
                                    <input type="time" class="form-control" id="apuracao" name="apuracao" value="{{ $tipoAposta->apuracao }}">
                                    <label for="apuracao">Apuração</label>
                                </div>
							</div>
							<div class="col-2">
                                <div class="form-group">
									<label class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" name="domingo" value="1" id="domingo" {{$tipoAposta->domingo ? 'checked' : ''}}>
											<span class="custom-control-indicator"></span>
										<span class="custom-control-description">Dom</span>
									</label>
									<label class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" name="segunda" value="1" id="segunda" {{$tipoAposta->segunda ? 'checked' : ''}}>
											<span class="custom-control-indicator"></span>
										<span class="custom-control-description">Seg</span>
									</label>
									<label class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" name="terca" value="1" id="terca" {{$tipoAposta->terca ? 'checked' : ''}}>
											<span class="custom-control-indicator"></span>
										<span class="custom-control-description">Ter</span>
									</label>
									<label class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" name="quarta" value="1" id="quarta" {{$tipoAposta->quarta ? 'checked' : ''}}>
											<span class="custom-control-indicator"></span>
										<span class="custom-control-description">Qua</span>
									</label>
									<label class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" name="quinta" value="1" id="quinta" {{$tipoAposta->quinta ? 'checked' : ''}}>
											<span class="custom-control-indicator"></span>
										<span class="custom-control-description">Qui</span>
									</label>
									<label class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" name="sexta" value="1" id="sexta" {{$tipoAposta->sexta ? 'checked' : ''}}>
											<span class="custom-control-indicator"></span>
										<span class="custom-control-description">Sex</span>
									</label>
									<label class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" name="sabado" value="1" id="sabado" {{$tipoAposta->sabado ? 'checked' : ''}}>
											<span class="custom-control-indicator"></span>
										<span class="custom-control-description">Sáb</span>
									</label>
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
<script type="text/javascript" src="../assets/js/apps/tiposAposta/show.js"></script>
</div>
@endsection