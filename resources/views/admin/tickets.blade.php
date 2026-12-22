@extends('layouts.cabinet')
@section('title', 'Обращения')
@section('cabinet')
<h1 class="h4 mb-3">Обращения пользователей</h1>
<form method="get" class="mb-3"><select name="status" class="form-select w-auto" onchange="this.form.submit()"><option value="">Все статусы</option>@foreach($statuses as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></form>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Тема</th><th>Пользователь</th><th>Дата</th><th>Статус</th></tr>
    @forelse($tickets as $t)
        <tr><td><a href="{{ route('admin.tickets.show', $t) }}">{{ $t->subject }}</a></td><td>{{ $t->user->fio }}</td><td>{{ $t->created_at->format('d.m.Y') }}</td><td>@include('partials.badge', ['text' => $t->status])</td></tr>
    @empty<tr><td colspan="4" class="text-muted">Обращений нет.</td></tr>@endforelse
</table>
{{ $tickets->links() }}
@endsection
