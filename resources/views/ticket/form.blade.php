<div id="title_action" class="page-layout simple tabbed">
	<div class="page-content">
		<div class="tab-content">
			<div class="tab-pane fade show active">
				<div class="card p-6">
					<form name="model_form" method="POST">
						@if (!empty($pule->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
							 <div style="font-size: 16pt;margin: auto;width: 520px;padding: 20px;border: 1px solid gray;">
                                <div class="form-group">
									<h2 style="text-align: center;">Loto+</h2>
                                    <b>Código: </b>{{ $pule->codigo }} <br> 
                                    <b>Vendedor: </b>{{ $dados['seller'] }} <br/>
                                    <b>Tipo de Aposta: </b>{{ $dados['tipo_aposta'] }} <br/>
                                    <b>Concurso: </b>{{ $concurso->numero_identificacao }} <br>
                                    <b>Cotação: </b>{{ $cotacao->quantidade_numeros }} números <br>
                                    <b>Prêmio: </b> {{ $dados['premio'] }} <br>
                                    <b>Valor da Aposta: </b> {{ $pule->valor }} <br>
                                    <b>Status: </b> {{ $dados['status'] }} <br>
                                    <b>Números: </b> {{ $pule->strNumeros }} <br> <br>
									@if($pule->strResultNumbers != '')
                                    <b>Resultados: </b> {{ $pule->strResultNumbers }} <br> <br>
									@endif
                                </div>
								<h2 style="text-align: center;">NUMEROS</h2>
								<div style="display: grid;grid-template-columns: auto auto auto auto auto;">
									@foreach($pule->numeros as $i)
										@if(count($pule->resultNumbers) > 0)
											@if(in_array($i, $pule->resultNumbers))
												<div style="margin: 10px; text-align: center; border: 1px solid green;color: green;font-size:32pt;padding: 17px 0px; border-radius: 50%;">{{($i)}}</div>
											@else
												<div style="margin: 10px; text-align: center; border: 1px solid red;color: red;font-size:32pt;padding: 17px 0px; border-radius: 50%;">{{($i)}}</div>
											@endif
										@else
											<div style="margin: 10px; text-align: center; border: 1px solid blue;color: blue;font-size:32pt;padding: 17px 0px; border-radius: 50%;">{{($i)}}</div>
										@endif
									@endforeach
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>