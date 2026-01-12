@extends('layouts.master')
@section('content')
<div id="title_action" class="page-layout simple tabbed">
	<!-- HEADER -->
	<div class="page-header bg-secondary text-auto row no-gutters align-items-center justify-content-between p-6">
		
		<div class="row no-gutters align-items-center">
			
			<a href="/lojas" class="btn btn-icon mr-4">
				<i class="icon icon-arrow-left"></i>
			</a>

			<div class="logo row no-gutters justify-content-center align-items-start justify-content-sm-start">
				<div class="logo-icon mr-3 mt-1">
					<i class="icon-store s-6"></i>
				</div>
				<div class="logo-text">
					@if (!empty($loja->id))
						<div class="h4">Editar loja</div>
						<div class="">{{ $loja->codigo." / ".$loja->nome }}</div>
					@else 
						<div class="h4">Cadastrar loja</div>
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

				<form name="model_form" method="POST" action="/lojas/{{$loja->id}}">
						@if (!empty($loja->id))
							<input type="hidden" name="_method" value="PATCH">
						@endif
						{{ csrf_field() }}

						<div class="row">
                            <div class="col-md-4">
								 <div class="form-group">
                                    <input type="text" class="form-control" id="codigo" name="codigo" value="{{ $loja->codigo }}">
                                    <label for="codigo">Código</label>
                                </div>
							</div>

							<div class="col-md-4">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="nome" name="nome" value="{{ $loja->nome }}">
                                    <label for="nome">Nome</label>
                                </div>
							</div>
							
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="apelido" name="apelido" value="{{ $loja->apelido }}">
                                    <label for="apelido">Apelido</label>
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
<script type="text/javascript" src="../assets/js/apps/lojas/show.js"></script>
</div>
@endsection