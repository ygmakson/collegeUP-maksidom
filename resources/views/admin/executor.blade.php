@extends('layouts.cabinet')
@section('title', ($executor->organization ?: $executor->fio))
@section('cabinet')
<a href="{{ route('admin.executors') }}" class="small">← Модерация</a>
<h1 class="h4 mt-2">{{ ($executor->organization ?: $executor->fio) }} @include('partials.badge', ['text' => $executor->moderation])</h1>
<div class="card shadow-sm mb-3"><div class="card-body">
    <b>ФИО:</b> {{ $executor->fio }} · <a href="{{ route('admin.users.show', $executor) }}">карточка пользователя</a><br>
    <b>Телефон:</b> {{ $executor->phone }} · <b>Email:</b> {{ $executor->email }}<br>
    <b>Город:</b> {{ $executor->city }} · <b>Категория:</b> {{ optional($executor->category)->name }}<br>
    <b>Описание:</b> {{ $executor->description ?: '—' }}<br><b>Контакты:</b> {{ $executor->contacts ?: '—' }}
    @if($executor->reject_reason)<br><b>Причина:</b> {{ $executor->reject_reason }}@endif
    @if($executor->photo)<div class="mt-2"><img src="{{ asset('storage/' . $executor->photo) }}" width="80" height="80" class="rounded object-fit-cover" alt=""></div>@endif
</div></div>
<div class="d-flex gap-2 mb-4">
    @if(in_array($executor->moderation, ['На модерации', 'Отклонён']))
        @include('partials.confirm', ['action' => route('admin.executors.approve', $executor), 'label' => 'Одобрить', 'class' => 'btn-success', 'text' => 'Одобрить профиль?'])
    @endif
    @if($executor->moderation === 'На модерации')
        @include('partials.confirm', ['action' => route('admin.executors.reject', $executor), 'label' => 'Отклонить', 'reason' => true, 'text' => 'Причина отклонения'])
    @endif
    @if($executor->moderation === 'Одобрен')
        @include('partials.confirm', ['action' => route('admin.executors.suspend', $executor), 'label' => 'Приостановить деятельность', 'reason' => true, 'text' => 'Причина приостановки'])
    @endif
    @if($executor->moderation === 'Заблокирован')
        @include('partials.confirm', ['action' => route('admin.executors.resume', $executor), 'label' => 'Возобновить деятельность', 'class' => 'btn-success', 'text' => 'Возобновить деятельность?'])
    @endif
</div>
<h2 class="h5">Услуги</h2>
<ul>@forelse($executor->executorServices as $s)<li>{{ $s->service->name }} — от {{ number_format($s->price, 0, ',', ' ') }} ₽ / {{ $s->unit }}</li>@empty<li class="text-muted">Нет</li>@endforelse</ul>
<h2 class="h5">Портфолио</h2>
<div class="row g-2 mb-3">@forelse($executor->portfolio as $p)<div class="col-4 col-md-3"><img src="{{ asset('storage/' . $p->image) }}" class="img-fluid rounded" alt=""></div>@empty<p class="text-muted">Нет</p>@endforelse</div>
<h2 class="h5">Последние заказы</h2>
<ul>@forelse($orders as $o)<li><a href="{{ route('admin.orders.show', $o) }}">{{ $o->title }}</a> @include('partials.badge', ['text' => $o->status])</li>@empty<li class="text-muted">Нет</li>@endforelse</ul>
@endsection
