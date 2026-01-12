@extends('layouts.master')
@section('content')
@if (!empty($usuario->id))
	<script type="text/javascript">
		function exibirSenha(e, b) {
			if (e.type === "password") {
				e.type = "text";
				b.children[0].className = 'icon-eye-off';
			} else {
				e.type = "password";
				b.children[0].className = 'icon-eye';
			}
		}
	</script>

	<div id="alterarSenhaModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="alterarSenhaModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<form method="POST" id="alterarSenha" action="/usuarios/{{ $usuario->id }}/alterarSenha" style="margin-bottom:0">
					{{ csrf_field() }}

					<div class="modal-header">
						<h5 class="modal-title" id="alterarSenhaModalLabel">Alteração de senha</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">×</span>
						</button>
					</div>
					<div class="modal-body">
						<div class="row">
                            <div class="col-md-8 offset-md-4">
								<div class="form-group input-group {{ $errors->has('password') ? ' has-error' : '' }} mb-4">
									<input id="password" type="password" class="form-control" name="password" aria-label="Senha" aria-describedby="exibirSenha" required>
									<label for="password">Senha</label>
									<span class="input-group-addon" id="exibirSenha" onclick="exibirSenha(document.getElementById('password'), this)">
										<i class="icon-eye"></i>
									</span>

									@if ($errors->has('password'))
										<span class="help-block">
											<strong>{{ $errors->first('password') }}</strong>
										</span>
									@endif
								</div>

								{{-- <div class="form-group input-group {{ $errors->has('password') ? ' has-error' : '' }} mb-4">
									<input id="password-confirm" type="password" class="form-control" name="password_confirmation" aria-label="Senha (Confirmação)" aria-describedby="exibirSenhaConfirmacao" required>
									<label for="password-confirm">Senha (Confirmação)</label>
									<span class="input-group-addon" id="exibirSenhaConfirmacao" onclick="exibirSenha(document.getElementById('password-confirm'), this)">
										<i class="icon-eye"></i>
									</span>
								</div> --}}
                            </div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
							<input 	type="hidden" name="_method" value="PATCH">
							<button type="submit" class="btn btn-primary">Salvar</button>
					</div>
				</form>
			</div>
		</div>
	</div>
@endif

<div id="title_action" class="page-layout simple tabbed">
	<!-- HEADER -->
	<div class="page-header bg-secondary text-auto row no-gutters align-items-center justify-content-between p-6">
		
		<div class="row no-gutters align-items-center">
			
			<a href="/usuarios" class="btn btn-icon mr-4">
				<i class="icon icon-arrow-left"></i>
			</a>

			<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
				<div class="logo-icon mr-3 mt-1">
					<i class="icon-account-box s-6"></i>
				</div>
				<div class="logo-text">
					@if (!empty($usuario->id))
						<div class="h4">Editar usuário</div>
						<div class="">{{ $usuario->nome." / ".$usuario->apelido }}</div>
					@else 
						<div class="h4">Cadastrar usuário</div>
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

				<form name="model_form" method="POST" action="/usuarios/{{$usuario->id}}">
						@if (!empty($usuario->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
                            <div class="col-4">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="nome" name="nome" value="{{ $usuario->nome }}">
                                    <label for="nome">Nome</label>
                                </div>
                            </div>
                            <div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="apelido" name="apelido" value="{{ $usuario->apelido }}">
                                    <label for="apelido">Apelido</label>
                                </div>
                            </div>
                            
							<div class="col-4">
                                <div class="form-group form-select">
                                    <label for="loja_id" >Loja</label>
									<select class="form-control" id="loja_id" name="loja_id">
										@if(empty($usuario->loja_id))
											<option value="" selected>Selecione...</option>
										@endif
										@foreach ($lojas as $loja)
										<option value="{{ $loja->id }}" {{$usuario->loja_id == $loja->id ? 'selected' : ''}}>{{ $loja->codigo.' -> '.$loja->nome }}</option>
										@endforeach
									</select>
                                </div>
							</div>
						</div>
						<div class="row">
							<div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="login_" name="login" value="{{ $usuario->login }}">
                                    <label for="login">Usuário</label>
                                </div>
							</div>
							<div class="col-2">
								<div class="form-group">
									
									@if (!empty($usuario->id))
										<button type="button" class="btn btn-secondary fuse-ripple-ready" data-toggle="modal" data-target="#alterarSenhaModal">Alterar senha</button>
										<input type="hidden" class="form-control" id="password" name="password" value="{{ $usuario->password }}">
									@else
										<input type="password" class="form-control" id="password" name="password" value="{{ $usuario->password }}">
										<label for="password">Senha</label>
									@endif
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="endereco" name="endereco" value="{{ $usuario->endereco }}">
                                    <label for="endereco">Endereço</label>
                                </div>
							</div>
							<div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="bairro" name="bairro" value="{{ $usuario->bairro }}">
                                    <label for="bairro">Bairro</label>
                                </div>
							</div>
							<div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="cidade" name="cidade" value="{{ $usuario->cidade }}">
                                    <label for="cidade">Cidade</label>
                                </div>
							</div>
							<div class="col-2">
                                <div class="form-group form-select">
                                    <label for="estado" >Estado</label>
									<select class="form-control" id="estado" name="estado">
										@if(empty($usuario->estado))
											<option value="" selected>Selecione...</option>
										@endif
										<option value="AC" {{($usuario->estado == 'AC' ? 'selected' : '')}}>Acre</option>
										<option value="AL" {{($usuario->estado == 'AL' ? 'selected' : '')}}>Alagoas</option>
										<option value="AP" {{($usuario->estado == 'AP' ? 'selected' : '')}}>Amapá</option>
										<option value="AM" {{($usuario->estado == 'AM' ? 'selected' : '')}}>Amazonas</option>
										<option value="BA" {{($usuario->estado == 'BA' ? 'selected' : '')}}>Bahia</option>
										<option value="CE" {{($usuario->estado == 'CE' ? 'selected' : '')}}>Ceará</option>
										<option value="DF" {{($usuario->estado == 'DF' ? 'selected' : '')}}>Distrito Federal</option>
										<option value="ES" {{($usuario->estado == 'ES' ? 'selected' : '')}}>Espírito Santo</option>
										<option value="GO" {{($usuario->estado == 'GO' ? 'selected' : '')}}>Goiás</option>
										<option value="MA" {{($usuario->estado == 'MA' ? 'selected' : '')}}>Maranhão</option>
										<option value="MT" {{($usuario->estado == 'MT' ? 'selected' : '')}}>Mato Grosso</option>
										<option value="MS" {{($usuario->estado == 'MS' ? 'selected' : '')}}>Mato Grosso do Sul</option>
										<option value="MG" {{($usuario->estado == 'MG' ? 'selected' : '')}}>Minas Gerais</option>
										<option value="PA" {{($usuario->estado == 'PA' ? 'selected' : '')}}>Pará</option>
										<option value="PB" {{($usuario->estado == 'PB' ? 'selected' : '')}}>Paraíba</option>
										<option value="PR" {{($usuario->estado == 'PR' ? 'selected' : '')}}>Paraná</option>
										<option value="PE" {{($usuario->estado == 'PE' ? 'selected' : '')}}>Pernambuco</option>
										<option value="PI" {{($usuario->estado == 'PI' ? 'selected' : '')}}>Piauí</option>
										<option value="RJ" {{($usuario->estado == 'RJ' ? 'selected' : '')}}>Rio de Janeiro</option>
										<option value="RN" {{($usuario->estado == 'RN' ? 'selected' : '')}}>Rio Grande do Norte</option>
										<option value="RS" {{($usuario->estado == 'RS' ? 'selected' : '')}}>Rio Grande do Sul</option>
										<option value="RO" {{($usuario->estado == 'RO' ? 'selected' : '')}}>Rondônia</option>
										<option value="RR" {{($usuario->estado == 'RR' ? 'selected' : '')}}>Roraima</option>
										<option value="SC" {{($usuario->estado == 'SC' ? 'selected' : '')}}>Santa Catarina</option>
										<option value="SP" {{($usuario->estado == 'SP' ? 'selected' : '')}}>São Paulo</option>
										<option value="SE" {{($usuario->estado == 'SE' ? 'selected' : '')}}>Sergipe</option>
										<option value="TO" {{($usuario->estado == 'TO' ? 'selected' : '')}}>Tocantins</option>
									</select>
                                </div>
							</div>
						</div>
						<div class="row">
							<div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="cep" name="cep" value="{{ $usuario->cep }}">
                                    <label for="cep">Cep</label>
                                </div>
							</div>
							<div class="col-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="telefone" name="telefone" value="{{ $usuario->telefone }}">
                                    <label for="telefone">Telefone</label>
                                </div>
							</div>
							<div class="col-4">
                                <div class="form-group">
                                    <input type="email" class="form-control" id="email" name="email" value="{{ $usuario->email }}">
                                    <label for="email">Email</label>
                                </div>
							</div>
							<div class="col-2">
                                <div class="form-group form-select">
                                    <label for="status" >Status</label>
									<select class="form-control" id="status" name="status">
										@if(empty($usuario->status))
											<option value="" selected>Selecione...</option>
										@endif
										<option value="0" {{($usuario->status == 0) ? 'selected' : ''}}>Ativo</option>
										<option value="1" {{($usuario->status == 1) ? 'selected' : ''}}>Inativo</option>
										<option value="2" {{($usuario->status == 2) ? 'selected' : ''}}>Teste</option>
									</select>
                                </div>
                            </div>
							<div class="col-2">
                                <div class="form-group form-select">
                                    <label for="status" >Mostrar prêmio</label>
									<select class="form-control" id="showprize" name="showprize">
										@if(empty($usuario->showprize))
											<option value="" selected>Selecione...</option>
										@endif
										<option value="1" {{($usuario->showprize == 1) ? 'selected' : ''}}>Mostrar</option>
										<option value="0" {{($usuario->showprize == 0) ? 'selected' : ''}}>Ocultar</option>
									</select>
                                </div>
                            </div>
							<div class="col-2">
                                <div class="form-group form-select">
                                    <label for="status" >Tipo de usuário</label>
									<select class="form-control" id="super" name="super">
										@if(Auth::user()->super=='S')
											@if(empty($usuario->super))
												<option value="" selected>Selecione...</option>
											@endif
											<option value="S" {{($usuario->super == 'S') ? 'selected' : ''}}>Super</option>
											<option value="M" {{($usuario->super == 'M') ? 'selected' : ''}}>Gerente</option>
											<option value="N" {{($usuario->super == 'N') ? 'selected' : ''}}>Vendedor</option>
										@else
											<option value="N" selected>Vendedor</option>
										@endif
									</select>
                                </div>
                            </div>
							<div class="col-2">
                                <div class="form-group form-select">
                                    <label for="status" >Gerente</label>
									<select class="form-control" id="manager_id" name="manager_id">
										@if(Auth::user()->super=='S')
											<option value="" selected>Selecione...</option>
											@foreach ($managers as $manager)
												<option value="{{ $manager->id }}" {{$usuario->manager_id == $manager->id ? 'selected' : ''}}>{{ $manager->nome }}</option>
											@endforeach
										@else
											<option value="{{Auth::user()->id}}" selected>{{Auth::user()->nome}}</option>
										@endif
									</select>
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
<script type="text/javascript" src="../assets/js/apps/usuarios/show.js"></script>
</div>
@endsection