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
            <h2>Recuperar senha</h2>

            @if (session('status'))
                <div class="success-message">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="auth-field">
                    <label for="email">Email</label>
                    <input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus />
                </div>

                <button class="auth-button" type="submit">Enviar link de recuperação</button>
            </form>

            <p style="margin-top:12px;text-align:center;color:#6b7f9c"><a class="auth-link" href="{{ route('login') }}">Voltar para login</a></p>
        </div>
    </div>
</div>
@endsection
