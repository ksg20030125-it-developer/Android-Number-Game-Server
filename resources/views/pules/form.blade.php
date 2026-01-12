@extends('layouts.master')
@section('content')
<div id="title_action" class="page-layout simple tabbed">
	<!-- HEADER -->
	<div class="page-header bg-secondary text-auto row no-gutters align-items-center justify-content-between p-6">		
		<div class="row no-gutters align-items-center">			
			<a href="/pules" class="btn btn-icon mr-4">
				<i class="icon icon-arrow-left"></i>
			</a>

			<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
				<div class="logo-icon mr-3 mt-1">
					<i class="icon-ticket-star s-6"></i>
				</div>
				<div class="logo-text">
					<div class="h4">Consulta NSU</div>
					<!-- <div class="">{{ $pule->codigo }}</div> -->
				</div>
			</div>
		</div>		
	</div>
	<!-- / HEADER -->

	<div class="page-content">

		<div class="tab-content">

			<div class="tab-pane fade show active">

				<div class="card p-6">

				<form name="model_form" method="POST" action="/pules/{{$pule->id}}">
						@if (!empty($pule->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
							 <div class="col-12">
                                <div class="form-group">
                                    <!-- <input type="text" class="form-control" id="codigo" name="codigo" value="{{ $pule->codigo }}"> -->
                                    <b>Código: </b>{{ $pule->codigo }} <br> <br>
                                    <b>Tipo de Aposta: </b>{{ $dados['tipo_aposta'] }}
                                    	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <br/>
                                    	<b>Concurso: </b>{{ $concurso->numero_identificacao }} <br>
                                    <b>Cotação: </b>{{ $cotacao->quantidade_numeros }} números <br>
                                    <b>Prêmio: </b> {{ $dados['premio'] }} <br>
                                    <b>Usuário: </b>  <br>
                                    <b>Data: </b>  <br>
                                    <b>Valor da Aposta: </b> {{ $pule->valor }} <br>
                                    <b>Status: </b> {{ $dados['status'] }} <br>
                                    <b>Números: </b> {{ $pule->numeros }} <br> <br>

                                    <!-- <button type="submit" class="btn btn-red" id="store_btn">
										Cancelar
									</button> -->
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
<script type="text/javascript" src="../assets/js/apps/pules/show.js"></script>
</div>
@endsection