@extends('layouts.cabinet')
@section('title', 'Мои заказы')
@section('cabinet')
<h1 class="h4 mb-3">Мои заказы</h1>
<form method="get" class="mb-3"><select name="status" class="form-select w-auto" onchange="this.form.submit()"><option value="">Все статусы</option>
    @foreach($statuses as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></form>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Заказ</th><th>Заказчик</th><th>Стоимость</th><th>Статус</th></tr>
    @forelse($orders as $o)
        <tr><td><a href="{{ route('work.show', $o) }}">{{ $o->title }}</a></td><td>{{ $o->customer->fio }}</td><td>{{ number_format($o->price, 0, ',', ' ') }} ₽</td><td>@include('partials.badge', ['text' => $o->status])</td></tr>
    @empty<tr><td colspan="4" class="text-muted">Заказов пока нет.</td></tr>@endforelse
</table>
{{ $orders->links() }}
@endsection
