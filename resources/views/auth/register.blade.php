@extends('layouts.master')

@section('content')
<div id="register" class="p-8">

    <div class="form-wrapper md-elevation-8 p-8">

        <div class="logo bg-secondary">
            <span>S</span>
        </div>

        <div class="title mt-4 mb-8">Criar uma conta</div>

        <form class="form-horizontal" method="POST" action="{{ route('register') }}">
            {{ csrf_field() }}

            <div class="form-group {{ $errors->has('nome') ? ' has-error' : '' }} mb-4">
                <input type="text" class="form-control" id="nome" name="nome" aria-describedby="nameHelp" />
                <label for="nome">Nome</label>

                @if ($errors->has('nome'))
                    <span class="help-block">
                        <strong>{{ $errors->first('nome') }}</strong>
                    </span>
                @endif
            </div>

            <div class="form-group {{ $errors->has('login') ? ' has-error' : '' }} mb-4">
                <input type="text" class="form-control" id="login_" name="login" aria-describedby="nameHelp" />
                <label for="login">Usuário</label>

                @if ($errors->has('login'))
                    <span class="help-block">
                        <strong>{{ $errors->first('login') }}</strong>
                    </span>
                @endif
            </div>

            <div class="form-group {{ $errors->has('email') ? ' has-error' : '' }} mb-4">
                <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" />
                <label for="email">Email</label>

                @if ($errors->has('email'))
                    <span class="help-block">
                        <strong>{{ $errors->first('email') }}</strong>
                    </span>
                @endif
            </div>

            <div class="form-group {{ $errors->has('password') ? ' has-error' : '' }} mb-4">
                <input id="password" type="password" class="form-control" name="password" required>
                <label for="password">Senha</label>

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
            </div>

            <div class="form-group {{ $errors->has('password') ? ' has-error' : '' }} mb-4">
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                <label for="password-confirm">Senha (Confirmação)</label>
            </div>

            <div class="form-group {{ $errors->has('loja_id') ? ' has-error' : '' }} mb-4">
                <div class="form-group form-select">
                    <label for="loja_id" class="form-control-label">Loja</label>
                    <select class="form-control" id="loja_id" name="loja_id">
                        @if(empty($usuario->loja_id))
                            <option value="" >Selecione...</option>
                        @endif
                        @foreach ($lojas as $loja)
                        <option value="{{ $loja->id }}">{{ $loja->codigo.' -> '.$loja->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="remember-forgot-password row no-gutters align-items-center justify-content-between pt-4">

                <div class="form-check remember-me mb-4">
                    <label class="form-check-label">
                        <input type="checkbox" class="form-check-input" name="remember" {{ old('remember') ? 'checked' : '' }} aria-label="Mantenha-me conectado" />
                        <span class="checkbox-icon"></span>
                        <span class="form-check-description">Mantenha-me conectado</span>
                    </label>
                </div>

            </div>

            <button type="submit" class="submit-button btn btn-block btn-secondary my-4 mx-auto" aria-label="LOG IN">
                Criar conta
            </button>

        </form>

    </div>
</div>
@endsection
