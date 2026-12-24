@extends('layouts.app')
@section('content')
@php
    $role = auth()->user()->role;
    if ($role === 'admin') {
        $menu = [['admin.dashboard', 'Статистика'], ['admin.users', 'Пользователи'], ['admin.executors', 'Модерация исполнителей'],
            ['admin.orders', 'Заявки'], ['admin.reviews', 'Отзывы'], ['admin.tickets', 'Обращения'], ['admin.contacts', 'Сообщения с сайта'],
            ['admin.categories', 'Категории'], ['admin.services', 'Виды услуг']];
    } elseif ($role === 'executor') {
        $menu = [['executor.profile', 'Профиль и портфолио'], ['executor.services', 'Мои услуги'], ['work.available', 'Доступные заявки'],
            ['work.offers', 'Мои предложения'], ['work.orders', 'Мои заказы'], ['executor.reviews', 'Отзывы и рейтинг'],
            ['tickets.index', 'Обращения'], ['profile', 'Личные данные'], ['notices.index', 'Уведомления']];
    } else {
        $menu = [['orders.index', 'Мои заявки'], ['orders.create', 'Создать заявку'], ['tickets.index', 'Обращения'],
            ['profile', 'Личные данные'], ['notices.index', 'Уведомления']];
    }
@endphp
<div class="container">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="list-group shadow-sm">
                @foreach($menu as [$name, $title])
                    <a class="list-group-item list-group-item-action {{ request()->url() === route($name) ? 'active bg-success border-success' : '' }}" href="{{ route($name) }}">
                        {{ $title }}
                        @if($name === 'notices.index')
                            @php $unread = \App\Models\Notice::where('user_id', auth()->id())->whereNull('read_at')->count(); @endphp
                            @if($unread > 0)
                                <span class="badge text-bg-danger float-end">{{ $unread }}</span>
                            @endif
                        @endif
                    </a>
                @endforeach
            </div>
            @if(auth()->user()->is_blocked)<div class="alert alert-danger mt-3 small">Аккаунт заблокирован: {{ auth()->user()->block_reason }}</div>@endif
        </div>
        <div class="col-lg-9">@yield('cabinet')</div>
    </div>
</div>
@endsection
