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
			<h2>Entrar</h2>

			@if($errors->any())
				<div class="error-message">{{ $errors->first() }}</div>
			@endif

			<form method="POST" action="{{ route('login.post') }}">
				@csrf

				<div class="auth-field">
					<label for="email">Email</label>
					<input id="email" class="auth-input" type="email" name="email" value="{{ old('email') }}" required autofocus />
				</div>

				<div class="auth-field">
					<label for="password">Senha</label>
					<input id="password" class="auth-input" type="password" name="password" required />
				</div>

				<div class="auth-actions">
					<label style="font-size:13px;color:#6b7f9c"><input type="checkbox" name="remember" /> Lembrar</label>
					<a class="auth-link" href="{{ route('password.request') }}">Esqueceu?</a>
				</div>

				<button class="auth-button" type="submit">Entrar</button>
			</form>

			<p style="margin-top:12px;text-align:center;color:#6b7f9c">Não tem conta? <a class="auth-link" href="{{ route('register') }}">Cadastre-se</a></p>
		</div>
	</div>
</div>
@endsection
