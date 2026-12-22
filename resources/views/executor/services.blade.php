@extends('layouts.cabinet')
@section('title', 'Мои услуги')
@section('cabinet')
<div class="d-flex justify-content-between mb-3"><h1 class="h4 mb-0">Мои услуги</h1><a class="btn btn-success btn-sm" href="{{ route('executor.services.create') }}">Добавить услугу</a></div>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Услуга</th><th>Категория</th><th>Цена</th><th></th></tr>
    @forelse($services as $s)
        <tr><td>{{ $s->service->name }}</td><td class="small">{{ $s->service->subcategory->category->name }} / {{ $s->service->subcategory->name }}</td>
            <td class="text-nowrap">от {{ number_format($s->price, 0, ',', ' ') }} ₽ / {{ $s->unit }}</td>
            <td class="text-nowrap"><a class="btn btn-outline-secondary btn-sm" href="{{ route('executor.services.edit', $s) }}">Изменить</a>
                @include('partials.confirm', ['action' => route('executor.services.delete', $s), 'method' => 'DELETE', 'label' => 'Удалить', 'text' => 'Удалить услугу? История заказов сохранится.'])</td></tr>
    @empty<tr><td colspan="4" class="text-muted">Услуг пока нет.</td></tr>@endforelse
</table>
{{ $services->links() }}
@endsection
