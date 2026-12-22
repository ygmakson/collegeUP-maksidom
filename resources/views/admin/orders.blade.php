@extends('layouts.cabinet')
@section('title', 'Заявки')
@section('cabinet')
<h1 class="h4 mb-3">Все заявки</h1>
<form method="get" class="card shadow-sm mb-3"><div class="card-body"><div class="row g-2">
    <div class="col-md-4"><select name="category_id" class="form-select"><option value="">Все категории</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><input name="city" class="form-control" placeholder="Город" value="{{ request('city') }}"></div>
    <div class="col-md-4"><select name="status" class="form-select"><option value="">Все статусы</option>@foreach($statuses as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
    <div class="col-md-3"><input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"></div>
    <div class="col-md-3"><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
    <div class="col-md-3"><input name="customer" class="form-control" placeholder="Заказчик" value="{{ request('customer') }}"></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-success flex-fill">Применить</button><a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary">✕</a></div>
</div></div></form>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>#</th><th>Заявка</th><th>Заказчик</th><th>Город</th><th>Создана</th><th>Статус</th></tr>
    @forelse($orders as $o)
        <tr><td>{{ $o->id }}</td><td><a href="{{ route('admin.orders.show', $o) }}">{{ $o->title }}</a> @if($o->is_blocked)<span class="badge text-bg-danger">блок</span>@endif<div class="small text-muted">{{ $o->category->name }}</div></td>
            <td>{{ $o->customer->fio }}</td><td>{{ $o->city }}</td><td>{{ $o->created_at->format('d.m.Y') }}</td><td>@include('partials.badge', ['text' => $o->status])</td></tr>
    @empty<tr><td colspan="6" class="text-muted">Заявок нет.</td></tr>@endforelse
</table>
{{ $orders->links() }}
@endsection
