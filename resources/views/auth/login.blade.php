@extends('layouts.app')
@section('title', 'Вход')
@section('content')
<div class="container"><div class="col-md-6 col-lg-4 mx-auto">
    <form method="post" action="{{ url('/login') }}" class="card shadow-sm"><div class="card-body">
        @csrf
        <h1 class="h4 mb-3">Вход</h1>
        <div class="mb-3"><label class="form-label">Логин</label><input name="login" class="form-control" value="{{ old('login') }}" required></div>
        <div class="mb-3"><label class="form-label">Пароль</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-success w-100">Войти</button>
        <div class="small mt-3">Нет аккаунта? <a href="{{ route('register') }}">Регистрация</a></div>
    </div></form>
</div></div>
@endsection
