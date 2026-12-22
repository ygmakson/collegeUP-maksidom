@extends('layouts.cabinet')
@section('title', 'Уведомления')
@section('cabinet')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h4 mb-0">Уведомления</h1>
    <form method="post" action="{{ route('notices.readAll') }}">@csrf<button class="btn btn-outline-success btn-sm">Прочитать все</button></form>
</div>
<div class="list-group shadow-sm">
    @forelse($notices as $n)
        <a href="{{ route('notices.read', $n) }}" class="list-group-item list-group-item-action {{ $n->read_at ? '' : 'fw-bold list-group-item-success' }}">
            {{ $n->text }}<div class="small text-muted fw-normal">{{ $n->created_at->format('d.m.Y H:i') }}</div>
        </a>
    @empty<div class="list-group-item text-muted">Уведомлений нет.</div>@endforelse
</div>
<div class="mt-3">{{ $notices->links() }}</div>
@endsection
