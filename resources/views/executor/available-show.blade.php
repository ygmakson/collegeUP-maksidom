@extends('layouts.cabinet')
@section('title', $order->title)
@section('cabinet')
<a href="{{ route('work.available') }}" class="small">← Доступные заявки</a>
<h1 class="h4 mt-2">{{ $order->title }} @include('partials.badge', ['text' => $order->status])</h1>
<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="row">
        <div class="col-md-6"><b>Категория:</b> {{ $order->category->name }} / {{ $order->subcategory->name }}<br><b>Город:</b> {{ $order->city }}<br><b>Адрес:</b> {{ $order->address }}</div>
        <div class="col-md-6"><b>Сроки:</b> {{ date('d.m.Y', strtotime($order->start_date)) }} – {{ date('d.m.Y', strtotime($order->end_date)) }}<br><b>Бюджет:</b> {{ number_format($order->budget_min, 0, ',', ' ') }}–{{ number_format($order->budget_max, 0, ',', ' ') }} ₽<br><b>Заказчик:</b> {{ $order->customer->fio }}</div>
    </div>
    <hr>{!! nl2br(e($order->description)) !!}
    @if(json_decode($order->photos ?? '[]', true))<div class="d-flex flex-wrap gap-2 mt-3">@foreach(json_decode($order->photos ?? '[]', true) as $p)<a href="{{ asset('storage/' . $p) }}" target="_blank"><img src="{{ asset('storage/' . $p) }}" height="90" class="rounded" alt=""></a>@endforeach</div>@endif
</div></div>

@if($active)
    <div class="alert alert-info">Ваше предложение: <b>{{ number_format($active->price, 0, ',', ' ') }} ₽</b>, {{ $active->days }} дн.
        <div class="mt-2 d-flex gap-2">
            <a href="{{ route('work.offers.edit', $active) }}" class="btn btn-outline-secondary btn-sm">Изменить</a>
            @include('partials.confirm', ['action' => route('work.offers.withdraw', $active), 'label' => 'Отозвать', 'text' => 'Отозвать предложение?'])
        </div></div>
@endif
@if($message)<div class="alert alert-warning">{{ $message }}</div>@endif
@if($canOffer)
    <h2 class="h5">Отправить предложение</h2>
    <form method="post" action="{{ route('work.offers.store', $order) }}" class="card shadow-sm"><div class="card-body">@csrf
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Итоговая стоимость, ₽</label><input type="number" min="1" name="price" class="form-control" value="{{ old('price') }}" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">Срок, дней</label><input type="number" min="1" name="days" class="form-control" value="{{ old('days') }}" required></div>
        </div>
        <div class="mb-3"><label class="form-label">Описание работ</label><textarea name="description" rows="3" class="form-control" required>{{ old('description') }}</textarea></div>
        <div class="mb-3"><label class="form-label">Комментарий заказчику</label><textarea name="comment" rows="2" class="form-control">{{ old('comment') }}</textarea></div>
        <button class="btn btn-success">Отправить</button>
    </div></form>
@endif
@endsection
