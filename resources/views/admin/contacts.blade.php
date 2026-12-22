@extends('layouts.cabinet')
@section('title', 'Сообщения с сайта')
@section('cabinet')
<h1 class="h4 mb-3">Сообщения из формы «Контакты»</h1>
@forelse($contacts as $c)
    <div class="card mb-2 {{ $c->is_read ? '' : 'border-warning' }}"><div class="card-body py-2">
        <div class="d-flex justify-content-between"><b>{{ $c->subject }}</b><span class="small text-muted">{{ $c->created_at->format('d.m.Y H:i') }}</span></div>
        <div class="small text-muted">{{ $c->name }} · {{ $c->email }}</div>
        <div>{!! nl2br(e($c->message)) !!}</div>
        <form method="post" action="{{ route('admin.contacts.read', $c) }}" class="mt-1">@csrf<button class="btn btn-outline-secondary btn-sm">{{ $c->is_read ? 'Отметить непрочитанным' : 'Отметить прочитанным' }}</button></form>
    </div></div>
@empty<p class="text-muted">Сообщений нет.</p>@endforelse
{{ $contacts->links() }}
@endsection
