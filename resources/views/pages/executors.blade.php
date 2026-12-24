@extends('layouts.app')
@section('title', 'Исполнители')
@section('content')
<div class="container">
    @include('partials.title', ['title' => 'Исполнители', 'sub' => 'Только мастера, прошедшие модерацию'])
    <form method="get" class="card shadow-sm mb-4"><div class="card-body"><div class="row g-2">
        <div class="col-md-3"><select name="category_id" class="form-select"><option value="">Все категории</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-3"><input name="city" class="form-control" placeholder="Город" value="{{ request('city') }}"></div>
        <div class="col-md-2"><select name="rating" class="form-select"><option value="">Любой рейтинг</option>
            @foreach([5, 4, 3, 2] as $r)<option value="{{ $r }}" @selected(request('rating') == $r)>от {{ $r }}</option>@endforeach</select></div>
        <div class="col-md-2"><input type="number" name="min_price" class="form-control" placeholder="Цена от" value="{{ request('min_price') }}"></div>
        <div class="col-md-2"><input type="number" name="max_price" class="form-control" placeholder="Цена до" value="{{ request('max_price') }}"></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-success flex-fill">Найти</button><a href="{{ route('executors') }}" class="btn btn-outline-secondary">✕</a></div>
    </div></div></form>
    <div class="row g-3">
        @forelse($executors as $e)
            <div class="col-md-6 col-lg-4"><div class="card h-100 shadow-sm"><div class="card-body">
                <div class="d-flex gap-3 align-items-center mb-2">
                    @include('partials.avatar', ['user' => $e])
                    <div><a class="fw-semibold" href="{{ route('executor', $e) }}">{{ ($e->organization ?: $e->fio) }}</a><div class="small text-muted">{{ $e->city }}</div></div>
                </div>
                <p class="small">{{ \Illuminate\Support\Str::limit($e->description, 100) }}</p>
                <div class="small text-muted mb-2">Услуги: {{ $e->executorServices->take(3)->map(fn ($s) => $s->service->name)->implode(', ') ?: '—' }}</div>
                <div class="d-flex justify-content-between small">
                    <span>@include('partials.stars', ['value' => $e->reviews->avg('rating')])</span>
                    <span>Заказов: {{ $e->doneOrders->count() }}</span>
                    <b>{{ $e->executorServices->min('price') ? 'от ' . number_format($e->executorServices->min('price'), 0, ',', ' ') . ' ₽' : '' }}</b>
                </div>
            </div></div></div>
        @empty<p class="text-muted">Исполнители не найдены.</p>@endforelse
    </div>
    <div class="mt-3">{{ $executors->links() }}</div>
</div>
@endsection
