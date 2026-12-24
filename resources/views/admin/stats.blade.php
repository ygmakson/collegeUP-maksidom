@extends('layouts.cabinet')
@section('title', 'Статистика платформы')
@section('cabinet')
<h1 class="h4 mb-3">Статистика платформы</h1>
<form method="get" class="mb-3 d-flex flex-wrap gap-2 align-items-center">
    <label for="period" class="form-label mb-0">Период:</label>
    <select name="period" id="period" class="form-select w-auto">
        <option value="month" @selected($period === 'month')>Текущий месяц</option>
        <option value="3months" @selected($period === '3months')>Последние 3 месяца</option>
        <option value="6months" @selected($period === '6months')>Последние 6 месяцев</option>
        <option value="year" @selected($period === 'year')>Текущий год</option>
        <option value="all" @selected($period === 'all')>Весь период</option>
    </select>
    <button class="btn btn-success">Показать</button>
</form>

<div class="row g-3 mb-4">
    @foreach([
        ['Заказчики', $stats['customers']],
        ['Исполнители', $stats['executors']],
        ['Прошли модерацию', $stats['approved']],
        ['Всего заявок', $stats['orders']],
        ['Открытые заявки', $stats['open']],
        ['Активные заказы', $stats['active']],
        ['Завершённые', $stats['completed']],
        ['Отменённые', $stats['cancelled']],
    ] as [$label, $value])
        <div class="col-6 col-xl-3"><div class="card h-100 shadow-sm"><div class="card-body">
            <div class="small text-muted">{{ $label }}</div>
            <div class="fs-3 fw-semibold">{{ $value }}</div>
        </div></div></div>
    @endforeach
    <div class="col-6 col-xl-3"><div class="card h-100 shadow-sm"><div class="card-body">
        <div class="small text-muted">Средний рейтинг исполнителей</div>
        <div class="fs-3 fw-semibold">{{ number_format($stats['rating'], 2, ',', ' ') }} / 5</div>
    </div></div></div>
</div>

<div class="card shadow-sm mb-3"><div class="card-body">
    <h2 class="h6 mb-3">Заявки по месяцам</h2>
    @php($maxOrders = max(1, $monthlyOrders->max('count')))
    @foreach($monthlyOrders as $month)
        <div class="d-flex align-items-center gap-2 mb-2">
            <div class="small text-muted" style="width: 65px">{{ $month['label'] }}</div>
            <div class="progress flex-grow-1" style="height: 18px">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $month['count'] / $maxOrders * 100 }}%" aria-valuenow="{{ $month['count'] }}" aria-valuemin="0" aria-valuemax="{{ $maxOrders }}"></div>
            </div>
            <div class="small fw-semibold" style="width: 35px">{{ $month['count'] }}</div>
        </div>
    @endforeach
</div></div>

<div class="card shadow-sm"><div class="card-body">
    <h2 class="h6 mb-3">Популярные категории по завершённым заказам</h2>
    @forelse($popularCategories as $category)
        <div class="d-flex justify-content-between border-bottom py-2">
            <span>{{ $category->name }}</span>
            <b>{{ $category->orders_count }}</b>
        </div>
    @empty
        <p class="text-muted mb-0">Данных пока нет.</p>
    @endforelse
</div></div>
@endsection
