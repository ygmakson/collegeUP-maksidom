@extends('layouts.cabinet')
@section('title', 'Обращения')
@section('cabinet')
<div class="d-flex justify-content-between mb-3"><h1 class="h4 mb-0">Мои обращения</h1><a class="btn btn-success btn-sm" href="{{ route('tickets.create') }}">Новое обращение</a></div>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Тема</th><th>Дата</th><th>Статус</th><th></th></tr>
    @forelse($tickets as $t)
        <tr><td>{{ $t->subject }}</td><td>{{ $t->created_at->format('d.m.Y') }}</td><td>@include('partials.badge', ['text' => $t->status])</td><td><a href="{{ route('tickets.show', $t) }}">Открыть</a></td></tr>
    @empty<tr><td colspan="4" class="text-muted">Обращений нет.</td></tr>@endforelse
</table>
{{ $tickets->links() }}
@endsection
