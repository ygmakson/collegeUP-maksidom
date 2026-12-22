@extends('layouts.cabinet')
@section('title', $order->title)
@section('cabinet')
<a href="{{ route('orders.index') }}" class="small">← Мои заявки</a>
<div class="d-flex flex-wrap justify-content-between gap-2 mt-2 mb-3">
    <h1 class="h4 mb-0">{{ $order->title }} @include('partials.badge', ['text' => $order->status])</h1>
    <div class="d-flex gap-2">
        @if(in_array($order->status, ['Открыта', 'Выбор исполнителя']))
            <a class="btn btn-outline-secondary btn-sm" href="{{ route('orders.edit', $order) }}">Редактировать</a>
            @if($order->status === 'Открыта' && $offers->where('status', 'Ожидает рассмотрения')->count())
                @include('partials.confirm', ['action' => route('orders.selecting', $order), 'label' => 'Перейти к выбору исполнителя', 'class' => 'btn-outline-primary', 'text' => 'Перейти к выбору исполнителя?'])
            @endif
            @include('partials.confirm', ['action' => route('orders.cancel', $order), 'label' => 'Отменить заявку', 'text' => 'Отменить заявку?'])
        @else
            @if(in_array($order->status, ['В работе', 'На проверке']))<a class="btn btn-outline-danger btn-sm" href="{{ route('tickets.create', ['order_id' => $order->id]) }}">Отмена через обращение</a>@endif
        @endif
    </div>
</div>
@if($order->is_blocked)<div class="alert alert-danger">Заявка заблокирована администратором: {{ $order->block_reason }}</div>@endif

<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="row">
        <div class="col-md-6"><b>Категория:</b> {{ $order->category->name }} / {{ $order->subcategory->name }}<br><b>Город:</b> {{ $order->city }}<br><b>Адрес:</b> {{ $order->address }}</div>
        <div class="col-md-6"><b>Сроки:</b> {{ date('d.m.Y', strtotime($order->start_date)) }} – {{ date('d.m.Y', strtotime($order->end_date)) }}<br>
            <b>Бюджет:</b> {{ number_format($order->budget_min, 0, ',', ' ') }}–{{ number_format($order->budget_max, 0, ',', ' ') }} ₽
            @if($order->price)<br><b>Стоимость работ:</b> {{ number_format($order->price, 2, ',', ' ') }} ₽@endif
            @if($order->executor)<br><b>Исполнитель:</b> <a href="{{ route('executor', $order->executor) }}">{{ ($order->executor->organization ?: $order->executor->fio) }}</a>, тел. {{ $order->executor->phone }}@endif</div>
    </div>
    <hr>{!! nl2br(e($order->description)) !!}
    @if(json_decode($order->photos ?? '[]', true))<div class="d-flex flex-wrap gap-2 mt-3">@foreach(json_decode($order->photos ?? '[]', true) as $p)<a href="{{ asset('storage/' . $p) }}" target="_blank"><img src="{{ asset('storage/' . $p) }}" height="90" class="rounded" alt=""></a>@endforeach</div>@endif
</div></div>

{{-- Предложения --}}
@if(in_array($order->status, ['Открыта', 'Выбор исполнителя']) || $offers->count())
    <h2 class="h5">Предложения исполнителей ({{ $offers->count() }})</h2>
    <div class="row g-3 mb-4">
        @forelse($offers as $o)
            <div class="col-md-6"><div class="card h-100 shadow-sm {{ $o->status === 'Принято' ? 'border-success' : '' }}"><div class="card-body">
                <div class="d-flex justify-content-between"><a class="fw-semibold" href="{{ route('executor', $o->user) }}">{{ ($o->user->organization ?: $o->user->fio) }}</a>@include('partials.badge', ['text' => $o->status])</div>
                <div class="small text-muted">@include('partials.stars', ['value' => $o->user->reviews->avg('rating')]) · заказов: {{ $o->user->doneOrders->count() }}</div>
                <div class="fs-5 fw-bold my-1">{{ number_format($o->price, 0, ',', ' ') }} ₽ <span class="fs-6 fw-normal text-muted">· {{ $o->days }} дн.</span></div>
                <div>{{ $o->description }}</div>
                @if($o->comment)<div class="small text-muted">Комментарий: {{ $o->comment }}</div>@endif
                <div class="small text-muted">{{ $o->created_at->format('d.m.Y H:i') }}</div>
                @if($o->status === 'Ожидает рассмотрения' && in_array($order->status, ['Открыта', 'Выбор исполнителя']) && !$order->is_blocked)
                    <div class="mt-2">@include('partials.confirm', ['action' => route('orders.accept', [$order, $o]), 'label' => 'Принять предложение', 'class' => 'btn-success', 'text' => 'Принять это предложение? Выбрать другого исполнителя будет нельзя.'])</div>
                @endif
            </div></div></div>
        @empty<p class="text-muted">Предложений пока нет.</p>@endforelse
    </div>
@endif

{{-- Этапы --}}
@if(in_array($order->status, ['В работе', 'На проверке', 'Завершена']))
    <h2 class="h5">Этапы работ</h2>
    @forelse($order->stages as $s)
        <div class="card shadow-sm mb-2"><div class="card-body">
            <div class="d-flex justify-content-between"><b>{{ $s->title }}</b>@include('partials.badge', ['text' => $s->status])</div>
            <div class="small text-muted">План: {{ date('d.m.Y', strtotime($s->planned_date)) }} · Факт: {{ $s->real_date ? date('d.m.Y', strtotime($s->real_date)) : '—' }} · {{ number_format($s->price, 2, ',', ' ') }} ₽</div>
            @if($s->description)<div>{{ $s->description }}</div>@endif
            @if($s->status === 'На доработке')<div class="text-danger small">Причина: {{ $s->rework_reason }}</div>@endif
            @if(json_decode($s->photos ?? '[]', true))<div class="d-flex flex-wrap gap-2 mt-2">@foreach(json_decode($s->photos ?? '[]', true) as $p)<a href="{{ asset('storage/' . $p) }}" target="_blank"><img src="{{ asset('storage/' . $p) }}" height="70" class="rounded" alt=""></a>@endforeach</div>@endif
            @if($s->status === 'На проверке' && $order->status === 'В работе')
                <div class="mt-2 d-flex gap-2">
                    @include('partials.confirm', ['action' => route('orders.stage.ok', [$order, $s]), 'label' => 'Подтвердить этап', 'class' => 'btn-success', 'text' => 'Подтвердить этап?'])
                    @include('partials.confirm', ['action' => route('orders.stage.back', [$order, $s]), 'label' => 'На доработку', 'reason' => true, 'text' => 'Причина возврата на доработку'])
                </div>
            @endif
        </div></div>
    @empty<p class="text-muted">Исполнитель ещё не создал этапы.</p>@endforelse
@endif

@if($order->status === 'На проверке')
    <div class="alert alert-warning"><b>Исполнитель отправил заказ на итоговую проверку.</b>
        <div class="mt-2 d-flex gap-2">
            @include('partials.confirm', ['action' => route('orders.done', $order), 'label' => 'Подтвердить завершение', 'class' => 'btn-success', 'text' => 'Подтвердить завершение работ?'])
            @include('partials.confirm', ['action' => route('orders.back', $order), 'label' => 'На доработку', 'reason' => true, 'text' => 'Причина возврата на доработку'])
        </div>
    </div>
@endif

@if($order->status === 'Завершена')
    <h2 class="h5 mt-4">Отзыв</h2>
    @if($order->review)
        <div class="card"><div class="card-body"><span class="text-warning">{{ str_repeat('★', $order->review->rating) }}</span> {{ $order->review->comment }}</div></div>
    @else
        <form method="post" action="{{ route('orders.review', $order) }}" class="card shadow-sm"><div class="card-body">@csrf
            <div class="mb-2"><label class="form-label">Оценка</label>
                <select name="rating" class="form-select w-auto">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} {{ str_repeat('★', $i) }}</option>@endfor</select></div>
            <textarea name="comment" rows="3" class="form-control mb-2" placeholder="Ваш отзыв" required></textarea>
            <button class="btn btn-success">Оставить отзыв</button>
        </div></form>
    @endif
@endif

<h2 class="h5 mt-4">История статусов</h2>
<ul class="small">
    @foreach($order->histories as $h)
        <li>{{ $h->created_at->format('d.m.Y H:i') }}: {{ $h->old_status ? $h->old_status . ' → ' : '' }}{{ $h->new_status }}@if($h->comment) — {{ $h->comment }}@endif</li>
    @endforeach
</ul>
@endsection
