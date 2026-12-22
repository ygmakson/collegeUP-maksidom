@extends('layouts.cabinet')
@section('title', 'Обращение')
@section('cabinet')
<a href="{{ route('admin.tickets') }}" class="small">← Обращения</a>
<h1 class="h4 mt-2">{{ $ticket->subject }} @include('partials.badge', ['text' => $ticket->status])</h1>
<div class="small text-muted mb-2">От: <a href="{{ route('admin.users.show', $ticket->user) }}">{{ $ticket->user->fio }}</a> @if($ticket->order)· заказ: <a href="{{ route('admin.orders.show', $ticket->order) }}">{{ $ticket->order->title }}</a>@endif</div>
<div class="card mb-2"><div class="card-body"><div class="small text-muted">{{ $ticket->created_at->format('d.m.Y H:i') }}</div>{!! nl2br(e($ticket->description)) !!}</div></div>
@foreach($ticket->messages as $m)
    <div class="card mb-2 {{ $m->is_admin ? 'border-success' : '' }}"><div class="card-body py-2"><div class="small text-muted">{{ $m->created_at->format('d.m.Y H:i') }} · {{ $m->is_admin ? 'Администратор' : $m->user->fio }}</div>{!! nl2br(e($m->body)) !!}</div></div>
@endforeach
<form method="post" action="{{ route('admin.tickets.reply', $ticket) }}" class="card shadow-sm mt-3"><div class="card-body">@csrf
    <textarea name="body" rows="3" class="form-control mb-2" placeholder="Ответ пользователю"></textarea>
    <div class="d-flex gap-2"><select name="status" class="form-select w-auto">@foreach($statuses as $s)<option @selected($ticket->status === $s)>{{ $s }}</option>@endforeach</select><button class="btn btn-success">Сохранить</button></div>
</div></form>
@endsection
