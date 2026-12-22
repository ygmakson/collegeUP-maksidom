@extends('layouts.cabinet')
@section('title', 'Обращение')
@section('cabinet')
<a href="{{ route('tickets.index') }}" class="small">← Все обращения</a>
<h1 class="h4 mt-2">{{ $ticket->subject }} @include('partials.badge', ['text' => $ticket->status])</h1>
@if($ticket->order)<div class="small text-muted mb-2">Заказ: {{ $ticket->order->title }}</div>@endif
<div class="card mb-2"><div class="card-body"><div class="small text-muted">{{ $ticket->created_at->format('d.m.Y H:i') }} · Вы</div>{!! nl2br(e($ticket->description)) !!}</div></div>
@foreach($ticket->messages as $m)
    <div class="card mb-2 {{ $m->is_admin ? 'border-success' : '' }}"><div class="card-body py-2">
        <div class="small text-muted">{{ $m->created_at->format('d.m.Y H:i') }} · {{ $m->is_admin ? 'Администратор' : 'Вы' }}</div>{!! nl2br(e($m->body)) !!}
    </div></div>
@endforeach
@if($ticket->status !== 'Закрыто')
    <form method="post" action="{{ route('tickets.reply', $ticket) }}" class="mt-3">@csrf
        <textarea name="body" rows="3" class="form-control mb-2" placeholder="Ваше сообщение" required></textarea>
        <button class="btn btn-success">Отправить</button>
    </form>
@else<div class="alert alert-secondary mt-3">Обращение закрыто.</div>@endif
@endsection
