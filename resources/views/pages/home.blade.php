@extends('layouts.app')
@section('title', 'Главная')
@section('content')
<div class="container">
    {{-- Поиск --}}
    <div class="bg-success text-white rounded-4 p-4 p-lg-5 mb-5 shadow-sm">
        <h1 class="display-6 fw-bold">Найдите мастера для любого ремонта</h1>
        <p class="lead">Размещайте заявки, сравнивайте предложения и следите за ходом работ.</p>
        <form method="get" action="{{ route('services') }}" class="row g-2 bg-white rounded-3 p-2 mx-0">
            <div class="col-md-4"><input name="q" class="form-control" placeholder="Название услуги или ключевые слова"></div>
            <div class="col-md-3">
                <select name="category_id" class="form-select"><option value="">Все категории</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
            </div>
            <div class="col-md-3"><input name="city" class="form-control" placeholder="Город"></div>
            <div class="col-md-2 d-grid"><button class="btn btn-success">Найти</button></div>
        </form>
    </div>

    <h2 class="h4 mb-3">Популярные категории</h2>
    <div class="row g-3 mb-5">
        @forelse($popularCategories as $c)
            <div class="col-6 col-lg-3">
                <a href="{{ route('services', ['category_id' => $c->id]) }}" class="card h-100 text-decoration-none shadow-sm">
                    <div class="card-body text-center">
                        <div class="fs-1">🛠</div>
                        <div class="fw-semibold text-body">{{ $c->name }}</div>
                        <div class="small text-muted">Завершённых заказов: {{ $c->orders->where('status', 'Завершена')->count() }}</div>
                    </div>
                </a>
            </div>
        @empty<p class="text-muted">Категорий пока нет.</p>@endforelse
    </div>

    <h2 class="h4 mb-3">Популярные исполнители</h2>
    <div class="row g-3 mb-5">
        @forelse($executors as $e)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm text-center"><div class="card-body">
                    @include('partials.avatar', ['user' => $e])
                    <div class="mt-2"><a class="fw-semibold" href="{{ route('executor', $e) }}">{{ ($e->organization ?: $e->fio) }}</a></div>
                    <div class="small text-muted">{{ $e->city }}</div>
                    <div>@include('partials.stars', ['value' => $e->reviews->avg('rating')])</div>
                    <div class="small text-muted">Заказов: {{ $e->doneOrders->count() }} · отзывов 4–5★: {{ $e->reviews->where('rating', '>=', 4)->count() }}</div>
                </div></div>
            </div>
        @empty<p class="text-muted">Исполнителей пока нет.</p>@endforelse
    </div>

    <h2 class="h4 mb-3">Последние заявки</h2>
    <div class="row g-3 mb-5">
        @forelse($orders as $o)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    @if($firstPhoto = ((json_decode($o->photos ?? '[]', true) ?? [])[0] ?? null))
                        <img src="{{ asset('storage/' . $firstPhoto) }}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="Фото заявки">
                    @endif
                    <div class="card-body">
                    <span class="badge text-bg-light">{{ $o->category->name }}</span>
                    <h3 class="h6 mt-2">{{ $o->title }}</h3>
                    <div class="small text-muted">{{ $o->city }} · {{ $o->created_at->format('d.m.Y') }}</div>
                    <div class="fw-bold mt-2">{{ number_format($o->budget_min, 0, ',', ' ') }}–{{ number_format($o->budget_max, 0, ',', ' ') }} ₽</div>
                    @auth @if(auth()->user()->role === 'executor')<a href="{{ route('work.available.show', $o) }}" class="btn btn-sm btn-outline-success mt-2">Подробнее</a>@endif
                    @else<a href="{{ route('login') }}" class="btn btn-sm btn-outline-success mt-2">Войти, чтобы откликнуться</a>@endauth
                </div></div>
            </div>
        @empty<p class="text-muted">Открытых заявок нет.</p>@endforelse
    </div>

    <h2 class="h4 mb-3">Преимущества</h2>
    <div class="row g-3 mb-5">
        @foreach([['✅','Проверенные исполнители','Профили проходят модерацию.'],['⭐','Честные отзывы','Отзыв — только после завершённого заказа.'],['📋','Контроль этапов','Вы подтверждаете каждый этап работ.'],['💰','Выгодные цены','Сравнивайте предложения мастеров.']] as [$icon, $t, $d])
            <div class="col-md-6 col-lg-3"><div class="card h-100 border-success shadow-sm"><div class="card-body"><div class="fs-2">{{ $icon }}</div><h3 class="h6">{{ $t }}</h3><p class="small text-muted mb-0">{{ $d }}</p></div></div></div>
        @endforeach
    </div>

    <h2 class="h4 mb-3">Как пользоваться сервисом</h2>
    <ol class="list-group list-group-numbered shadow-sm mb-3">
        <li class="list-group-item">Зарегистрируйтесь как заказчик или исполнитель.</li>
        <li class="list-group-item">Заказчик создаёт заявку с описанием и фото.</li>
        <li class="list-group-item">Исполнители присылают предложения — вы выбираете лучшее.</li>
        <li class="list-group-item">Следите за этапами, подтвердите результат и оставьте отзыв.</li>
    </ol>
    <a href="{{ route('how') }}" class="btn btn-outline-success">Подробнее</a>
</div>
@endsection
