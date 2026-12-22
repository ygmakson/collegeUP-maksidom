@extends('layouts.cabinet')
@section('title', 'Пользователи')
@section('cabinet')
<h1 class="h4 mb-3">Пользователи</h1>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" class="form-control" placeholder="ФИО, логин, email" value="{{ request('q') }}"></div>
    <div class="col-md-3"><select name="role" class="form-select"><option value="">Все роли</option><option value="customer" @selected(request('role') === 'customer')>Заказчики</option><option value="executor" @selected(request('role') === 'executor')>Исполнители</option></select></div>
    <div class="col-md-3"><select name="status" class="form-select"><option value="">Любой статус</option><option value="active" @selected(request('status') === 'active')>Активные</option><option value="blocked" @selected(request('status') === 'blocked')>Заблокированные</option></select></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-success">Найти</button></div>
</form>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>ФИО</th><th>Логин</th><th>Роль</th><th>Email</th><th>Статус</th></tr>
    @foreach($users as $u)
        <tr><td><a href="{{ route('admin.users.show', $u) }}">{{ $u->fio }}</a></td><td>{{ $u->login }}</td><td>{{ $u->role === 'executor' ? 'Исполнитель' : 'Заказчик' }}</td><td>{{ $u->email }}</td>
            <td>@if($u->is_blocked)<span class="badge text-bg-danger">Заблокирован</span>@else<span class="badge text-bg-success">Активен</span>@endif</td></tr>
    @endforeach
</table>
{{ $users->links() }}
@endsection
