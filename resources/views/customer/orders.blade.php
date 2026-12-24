@extends('layouts.cabinet')
@section('title', 'Мои заявки')
@section('cabinet')
<div class="d-flex justify-content-between mb-3"><h1 class="h4 mb-0">Мои заявки</h1><a class="btn btn-success btn-sm" href="{{ route('orders.create') }}">Создать заявку</a></div>
<form method="get" class="mb-3">
    <select name="status" class="form-select w-auto" onchange="this.form.submit()"><option value="">Все статусы</option>
        @foreach($statuses as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select>
</form>
<div class="table-responsive"><table class="table bg-white shadow-sm align-middle">
    <tr><th>Название</th><th>Категория</th><th>Создана</th><th>Бюджет</th><th>Предложений</th><th>Статус</th></tr>
    @forelse($orders as $o)
        <tr>
            <td>
                @if($firstPhoto = ((json_decode($o->photos ?? '[]', true) ?? [])[0] ?? null))
                    <img src="{{ asset('storage/' . $firstPhoto) }}" class="rounded me-2" style="width: 64px; height: 48px; object-fit: cover;" alt="Фото заявки">
                @endif
                <a href="{{ route('orders.show', $o) }}">{{ $o->title }}</a> @if($o->is_blocked)<span class="badge text-bg-danger">заблокирована</span>@endif
            </td>
            <td>{{ $o->category->name }}</td><td>{{ $o->created_at->format('d.m.Y') }}</td>
            <td class="text-nowrap">{{ number_format($o->budget_min, 0, ',', ' ') }}–{{ number_format($o->budget_max, 0, ',', ' ') }} ₽</td>
            <td>{{ $o->offers_count }}</td><td>@include('partials.badge', ['text' => $o->status])</td>
        </tr>
    @empty<tr><td colspan="6" class="text-muted">Заявок нет.</td></tr>@endforelse
</table></div>
{{ $orders->links() }}
@endsection
