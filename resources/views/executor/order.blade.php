@extends('layouts.cabinet')
@section('title', $order->title)
@section('cabinet')
<a href="{{ route('work.orders') }}" class="small">← Мои заказы</a>
<h1 class="h4 mt-2">{{ $order->title }} @include('partials.badge', ['text' => $order->status])</h1>
<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="row">
        <div class="col-md-6"><b>Заказчик:</b> {{ $order->customer->fio }}<br><b>Телефон:</b> {{ $order->customer->phone }}<br><b>Email:</b> {{ $order->customer->email }}</div>
        <div class="col-md-6"><b>Адрес:</b> {{ $order->city }}, {{ $order->address }}<br><b>Сроки:</b> {{ date('d.m.Y', strtotime($order->start_date)) }} – {{ date('d.m.Y', strtotime($order->end_date)) }}<br><b>Стоимость:</b> {{ number_format($order->price, 2, ',', ' ') }} ₽</div>
    </div>
    <hr>{!! nl2br(e($order->description)) !!}
    @if(json_decode($order->photos ?? '[]', true))<div class="d-flex flex-wrap gap-2 mt-3">@foreach(json_decode($order->photos ?? '[]', true) as $p)<a href="{{ asset('storage/' . $p) }}" target="_blank"><img src="{{ asset('storage/' . $p) }}" height="80" class="rounded" alt=""></a>@endforeach</div>@endif
</div></div>

<h2 class="h5">Этапы <small class="text-muted">(сумма {{ number_format($sum, 2, ',', ' ') }} из {{ number_format($order->price, 2, ',', ' ') }} ₽)</small></h2>
@foreach($order->stages as $s)
    <div class="card shadow-sm mb-2"><div class="card-body">
        <div class="d-flex justify-content-between"><b>{{ $s->title }}</b>@include('partials.badge', ['text' => $s->status])</div>
        <div class="small text-muted">План: {{ date('d.m.Y', strtotime($s->planned_date)) }} · Факт: {{ $s->real_date ? date('d.m.Y', strtotime($s->real_date)) : '—' }} · {{ number_format($s->price, 2, ',', ' ') }} ₽</div>
        @if($s->description)<div>{{ $s->description }}</div>@endif
        @if($s->status === 'На доработке')<div class="text-danger small">Причина доработки: {{ $s->rework_reason }}</div>@endif
        @if(json_decode($s->photos ?? '[]', true))<div class="d-flex flex-wrap gap-2 mt-2">@foreach(json_decode($s->photos ?? '[]', true) as $p)<a href="{{ asset('storage/' . $p) }}" target="_blank"><img src="{{ asset('storage/' . $p) }}" height="60" class="rounded" alt=""></a>@endforeach</div>@endif

        @if($order->status === 'В работе' && in_array($s->status, ['Запланирован', 'В работе', 'На доработке']))
            <div class="mt-2 d-flex flex-wrap gap-2 align-items-start">
                @if($s->status !== 'В работе')
                    <form method="post" action="{{ route('work.stage.start', [$order, $s]) }}">@csrf<button class="btn btn-outline-primary btn-sm">Взять в работу</button></form>
                @endif
                <form method="post" action="{{ route('work.stage.send', [$order, $s]) }}" enctype="multipart/form-data" class="d-flex gap-2">@csrf
                    <input type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                    <button class="btn btn-success btn-sm text-nowrap">На проверку</button>
                </form>
                <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#e{{ $s->id }}">Изменить</button>
            </div>
            <div class="collapse mt-2" id="e{{ $s->id }}">
                <form method="post" action="{{ route('work.stage.update', [$order, $s]) }}" class="row g-2">@csrf @method('PUT')
                    <div class="col-md-4"><input name="title" class="form-control form-control-sm" value="{{ $s->title }}" required></div>
                    <div class="col-md-3"><input type="date" name="planned_date" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime($s->planned_date)) }}" required></div>
                    <div class="col-md-3"><input type="number" step="0.01" min="0" name="price" class="form-control form-control-sm" value="{{ $s->price }}" required></div>
                    <div class="col-md-2 d-grid"><button class="btn btn-dark btn-sm">Сохранить</button></div>
                    <div class="col-12"><input name="description" class="form-control form-control-sm" value="{{ $s->description }}" placeholder="Описание"></div>
                </form>
            </div>
        @endif
    </div></div>
@endforeach
@if($order->stages->isEmpty())<p class="text-muted">Этапов нет. Создайте хотя бы один.</p>@endif

@if($order->status === 'В работе')
    <form method="post" action="{{ route('work.stage.store', $order) }}" class="card shadow-sm mb-3"><div class="card-body">@csrf
        <h3 class="h6">Новый этап</h3>
        <div class="row g-2">
            <div class="col-md-4"><input name="title" class="form-control" placeholder="Название" value="{{ old('title') }}" required></div>
            <div class="col-md-3"><input type="date" name="planned_date" class="form-control" value="{{ old('planned_date') }}" required></div>
            <div class="col-md-3"><input type="number" step="0.01" min="0" name="price" class="form-control" placeholder="Стоимость, ₽" value="{{ old('price') }}" required></div>
            <div class="col-md-2 d-grid"><button class="btn btn-success">Добавить</button></div>
            <div class="col-12"><input name="description" class="form-control" placeholder="Описание этапа" value="{{ old('description') }}"></div>
        </div>
    </div></form>
    @include('partials.confirm', ['action' => route('work.order.send', $order), 'label' => 'Отправить заказ на итоговую проверку', 'class' => 'btn-primary', 'text' => 'Отправить заказ заказчику на проверку?'])
@endif
@if($order->review)<div class="card mt-3"><div class="card-body"><b>Отзыв:</b> <span class="text-warning">{{ str_repeat('★', $order->review->rating) }}</span> {{ $order->review->comment }}</div></div>@endif
@endsection
