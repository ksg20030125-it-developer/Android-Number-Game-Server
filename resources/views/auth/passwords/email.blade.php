@extends('layouts.master')

@section('content')
<div id="forgot-password" class="p-8">

    <div class="form-wrapper md-elevation-8 p-8">

        <div class="logo bg-secondary">
            <span>S</span>
        </div>

        <div class="title mt-4 mb-8">Recupere sua senha</div>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form class="form-horizontal" method="POST" action="{{ route('password.email') }}">
            {{ csrf_field() }}

            <div class="form-group {{ $errors->has('email') ? ' has-error' : '' }} mb-4">
                <input type="email" class="form-control" id="forgotPasswordFormInputEmail" name="email" aria-describedby="emailHelp" placeholder=" " value="{{ old('email') }}" required/>
                <label for="forgotPasswordFormInputEmail">Email</label>
            </div>

            @if ($errors->has('email'))
                <span class="help-block">
                    <strong>{{ $errors->first('email') }}</strong>
                </span>
            @endif

            <button type="submit" class="submit-button btn btn-block btn-secondary mt-8 mb-4 mx-auto" aria-label="Enviar link">
                Enviar link
            </button>

        </form>

        <div class="login row align-items-center justify-content-center mt-8 mb-6 mx-auto">
            <a href="{{ route('login') }}" class="mb-4 text-secondary">Voltar para o login</a>
        </div>

    </div>
</div>
@endsection
