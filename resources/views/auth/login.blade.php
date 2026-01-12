@extends('layouts.master')

@section('content')
<div id="login" class="p-8">

    <div class="form-wrapper md-elevation-8 p-8">

        <div class="logo bg-secondary">
            <span>S</span>
        </div>

        <div class="title mt-4 mb-8">Faça login em sua conta</div>

        <form class="form-horizontal" method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}

            <div class="form-group {{ $errors->has('login') ? ' has-error' : '' }} mb-4">
                <input type="text" class="form-control" id="login_" name="login" aria-describedby="loginHelp" placeholder=" " value="{{ old('login') }}" required autofocus />
                <label for="login">Usuário</label>

                @if ($errors->has('login'))
                    <span class="help-block">
                        <strong>{{ $errors->first('login') }}</strong>
                    </span>
                @endif
            </div>

            <div class="form-group {{ $errors->has('password') ? ' has-error' : '' }} mb-4">
                <input type="password" class="form-control" id="senha" name="password" placeholder=" " required />
                <label for="senha">Senha</label>

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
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

            <button type="submit" class="submit-button btn btn-block btn-secondary my-4 mx-auto" aria-label="Entrar">
                Entrar
            </button>
            <a href="/lotomais.apk" class="mx-auto" style="margin-left:25%;">Baixe o aplicativo móvel</a>
        </form>

    </div>
</div>
@endsection