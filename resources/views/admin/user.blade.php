@extends('layouts.cabinet')
@section('title', $user->fio)
@section('cabinet')
<a href="{{ route('admin.users') }}" class="small">← Пользователи</a>
<div class="d-flex flex-wrap justify-content-between mt-2 mb-3 gap-2">
    <h1 class="h4 mb-0">{{ $user->fio }} @if($user->is_blocked)<span class="badge text-bg-danger">Заблокирован</span>@endif</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-secondary btn-sm">Редактировать</a>
        @if($user->is_blocked)
            @include('partials.confirm', ['action' => route('admin.users.unblock', $user), 'label' => 'Разблокировать', 'class' => 'btn-success', 'text' => 'Разблокировать пользователя?'])
        @else
            @include('partials.confirm', ['action' => route('admin.users.block', $user), 'label' => 'Заблокировать', 'reason' => true, 'text' => 'Причина блокировки'])
        @endif
    </div>
</div>
<div class="card shadow-sm mb-3"><div class="card-body">
    <b>Роль:</b> {{ $user->role === 'executor' ? 'Исполнитель' : 'Заказчик' }}<br><b>Логин:</b> {{ $user->login }}<br><b>Телефон:</b> {{ $user->phone }}<br><b>Email:</b> {{ $user->email }}<br>
    <b>Регистрация:</b> {{ $user->created_at->format('d.m.Y H:i') }}
    @if($user->is_blocked)<br><b>Причина блокировки:</b> {{ $user->block_reason }}@endif
    @if($user->role === 'executor')<br><b>Профиль:</b> @include('partials.badge', ['text' => $user->moderation]) <a href="{{ route('admin.executors.show', $user) }}">открыть</a>@endif
</div></div>
<h2 class="h5">Активные заявки и заказы</h2>
<ul>@forelse($active as $o)<li><a href="{{ route('admin.orders.show', $o) }}">{{ $o->title }}</a> @include('partials.badge', ['text' => $o->status])</li>@empty<li class="text-muted">Нет</li>@endforelse</ul>
<h2 class="h5">История</h2>
<ul>@forelse($history as $o)<li><a href="{{ route('admin.orders.show', $o) }}">{{ $o->title }}</a> @include('partials.badge', ['text' => $o->status])</li>@empty<li class="text-muted">Нет</li>@endforelse</ul>
@endsection
