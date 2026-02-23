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
            <h2>Cadastre-se</h2>

            @if($errors->any())
                <div class="error-message">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <div class="auth-field">
                    <label for="name">Nome</label>
                    <input id="name" class="auth-input" type="text" name="name" value="{{ old('name') }}" required autofocus />
                </div>

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required />
                </div>

                <div class="auth-field">
                    <label for="password">Senha</label>
                    <input id="password" class="auth-input" type="password" name="password" required />
                </div>

                <div class="auth-field">
                    <label for="password_confirmation">Confirme a senha</label>
                    <input id="password_confirmation" class="auth-input" type="password" name="password_confirmation" required />
                </div>

                <button class="auth-button" type="submit">Criar conta</button>
            </form>

            <p style="margin-top:12px;text-align:center;color:#6b7f9c">Já tem conta? <a class="auth-link" href="{{ route('login') }}">Entrar</a></p>
        </div>
    </div>
</div>
@endsection
