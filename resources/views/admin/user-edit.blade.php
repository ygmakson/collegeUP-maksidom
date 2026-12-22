@extends('layouts.cabinet')
@section('title', 'Редактирование пользователя')
@section('cabinet')
<h1 class="h4 mb-3">Редактирование: {{ $user->login }}</h1>
<form method="post" action="{{ route('admin.users.update', $user) }}" class="card shadow-sm"><div class="card-body">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">ФИО</label><input name="fio" class="form-control" value="{{ old('fio', $user->fio) }}" required></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Логин</label><input name="login" class="form-control" value="{{ old('login', $user->login) }}" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Телефон</label><input name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required></div>
    </div>
    <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div>
    <button class="btn btn-success">Сохранить</button> <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">Отмена</a>
</div></form>
@endsection
