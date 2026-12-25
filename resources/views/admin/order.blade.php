@extends('layouts.cabinet')
@section('title', $order->title)
@section('cabinet')
<a href="{{ route('admin.orders') }}" class="small">← Заявки</a>
<div class="d-flex flex-wrap justify-content-between mt-2 mb-3 gap-2">
    <h1 class="h4 mb-0">{{ $order->title }} @include('partials.badge', ['text' => $order->status])</h1>
    @if($order->is_blocked)
        @include('partials.confirm', ['action' => route('admin.orders.unblock', $order), 'label' => 'Разблокировать заявку', 'class' => 'btn-success', 'text' => 'Разблокировать заявку?'])
    @else
        @include('partials.confirm', ['action' => route('admin.orders.block', $order), 'label' => 'Заблокировать заявку', 'reason' => true, 'text' => 'Причина блокировки заявки'])
    @endif
</div>
@if($order->is_blocked)<div class="alert alert-danger">Заблокирована: {{ $order->block_reason }}</div>@endif
<div class="card shadow-sm mb-3"><div class="card-body">
    <b>Заказчик:</b> <a href="{{ route('admin.users.show', $order->customer) }}">{{ $order->customer->fio }}</a><br>
    <b>Исполнитель:</b> @if($order->executor)<a href="{{ route('admin.users.show', $order->executor) }}">{{ $order->executor->fio }}</a>@else —@endif<br>
    <b>Категория:</b> {{ $order->category->name }} / {{ $order->subcategory->name }}<br><b>Адрес:</b> {{ $order->city }}, {{ $order->address }}<br>
    <b>Сроки:</b> {{ date('d.m.Y', strtotime($order->start_date)) }} – {{ date('d.m.Y', strtotime($order->end_date)) }}<br>
    <b>Бюджет:</b> {{ number_format($order->budget_min, 0, ',', ' ') }}–{{ number_format($order->budget_max, 0, ',', ' ') }} ₽ @if($order->price)· <b>Цена:</b> {{ number_format($order->price, 2, ',', ' ') }} ₽@endif
    <hr>{!! nl2br(e($order->description)) !!}
    @if($photos = (json_decode($order->photos ?? '[]', true) ?? []))
        <div class="d-flex flex-wrap gap-2 mt-3">
            @foreach($photos as $photo)
                <a href="{{ asset('storage/' . $photo) }}" target="_blank" rel="noopener">
                    <img src="{{ asset('storage/' . $photo) }}" height="90" class="rounded" alt="Фото заявки">
                </a>
            @endforeach
        </div>
    @endif
</div></div>
<h2 class="h5">Предложения</h2>
<ul>@forelse($order->offers as $o)<li>{{ $o->user->fio }} — {{ number_format($o->price, 0, ',', ' ') }} ₽, {{ $o->days }} дн. @include('partials.badge', ['text' => $o->status])</li>@empty<li class="text-muted">Нет</li>@endforelse</ul>
<h2 class="h5">Этапы</h2>
<ul>@forelse($order->stages as $s)<li>{{ $s->title }} — {{ number_format($s->price, 2, ',', ' ') }} ₽ @include('partials.badge', ['text' => $s->status])</li>@empty<li class="text-muted">Нет</li>@endforelse</ul>
<h2 class="h5">История статусов</h2>
<ul class="small">@foreach($order->histories as $h)<li>{{ $h->created_at->format('d.m.Y H:i') }}: {{ $h->old_status ? $h->old_status . ' → ' : '' }}{{ $h->new_status }}@if($h->comment) — {{ $h->comment }}@endif @if($h->user)({{ $h->user->fio }})@endif</li>@endforeach</ul>
@endsection
