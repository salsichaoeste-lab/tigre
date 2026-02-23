@extends('layouts.app')

@section('content')
<div class="phone-mock">
    <div class="app-header">
        <div class="header-top">
            <div class="logo">Tigre <span>da</span> Sorte</div>
        </div>
    </div>

    <div class="page-container">
        <div class="auth-card">
            <h2>Redefinir senha</h2>

            @if($errors->any())
                <div class="error-message">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token ?? '' }}">

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input id="email" class="auth-input" type="email" name="email" value="{{ $email ?? old('email') }}" required autofocus />
                </div>

                <div class="auth-field">
                    <label for="password">Nova senha</label>
                    <input id="password" class="auth-input" type="password" name="password" required />
                </div>

                <div class="auth-field">
                    <label for="password_confirmation">Confirme a senha</label>
                    <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required />
                </div>

                <button class="auth-button" type="submit">Redefinir senha</button>
            </form>

            <p style="margin-top:12px;text-align:center;color:#6b7f9c"><a class="auth-link" href="{{ route('login') }}">Voltar para login</a></p>
        </div>
    </div>
</div>
@endsection
