@extends('layouts.master')

@section('content')
<div id="reset-password" class="p-8">

    <div class="form-wrapper md-elevation-8 p-8">

        <div class="logo bg-secondary">
            <span>S</span>
        </div>

        <div class="title mt-4 mb-8">Redefinir sua senha</div>

        <form class="form-horizontal" method="POST" action="{{ route('password.request') }}">
            {{ csrf_field() }}

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group {{ $errors->has('email') ? ' has-error' : '' }} mb-4">
                <input type="email" name="email" class="form-control" id="resetPasswordFormInputEmail" aria-describedby="emailHelp" placeholder=" " value="{{ $email or old('email') }}" required autofocus/>
                <label for="resetPasswordFormInputEmail">Email</label>
            </div>

            @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
            @endif

            <div class="form-group {{ $errors->has('password') ? ' has-error' : '' }} mb-4">
                <input name="password" type="password" class="form-control" id="registerFormInputPassword" required/>
                <label for="registerFormInputPassword">Senha</label>
            </div>

            @if ($errors->has('password'))
                <span class="help-block">
                    <strong>{{ $errors->first('password') }}</strong>
                </span>
            @endif

            <div class="form-group {{ $errors->has('password_confirmation') ? ' has-error' : '' }} mb-4">
                <input type="password" name="password_confirmation" class="form-control" id="registerFormInputPasswordConfirm" required/>
                <label for="registerFormInputPasswordConfirm">Senha (Confirmação)</label>
            </div>

            @if ($errors->has('password_confirmation'))
                <span class="help-block">
                    <strong>{{ $errors->first('password_confirmation') }}</strong>
                </span>
            @endif

            <button type="submit" class="submit-button btn btn-block btn-secondary mt-8 mb-4 mx-auto" aria-label="RESET MY PASSWORD">
                Redefinir minha senha
            </button>

        </form>
    </div>
</div>
@endsection
