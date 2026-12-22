@extends('layouts.cabinet')
@section('title', 'Модерация исполнителей')
@section('cabinet')
<h1 class="h4 mb-3">Модерация исполнителей</h1>
<form method="get" class="mb-3"><select name="status" class="form-select w-auto" onchange="this.form.submit()">
    <option value="all" @selected($status === 'all')>Все</option>@foreach($statuses as $s)<option @selected($status === $s)>{{ $s }}</option>@endforeach</select></form>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Исполнитель</th><th>Город</th><th>Регистрация</th><th>Статус</th></tr>
    @forelse($executors as $e)
        <tr><td><a href="{{ route('admin.executors.show', $e) }}">{{ ($e->organization ?: $e->fio) }}</a><div class="small text-muted">{{ $e->fio }}</div></td><td>{{ $e->city }}</td><td>{{ $e->created_at->format('d.m.Y') }}</td><td>@include('partials.badge', ['text' => $e->moderation])</td></tr>
    @empty<tr><td colspan="4" class="text-muted">Нет исполнителей с таким статусом.</td></tr>@endforelse
</table>
{{ $executors->links() }}
@endsection
