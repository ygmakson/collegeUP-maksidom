@extends('layouts.cabinet')
@section('title', 'Виды услуг')
@section('cabinet')
<div class="d-flex justify-content-between mb-3"><h1 class="h4 mb-0">Справочник видов услуг</h1><a href="{{ route('admin.services.create') }}" class="btn btn-success btn-sm">Добавить</a></div>
<form method="get" class="mb-3"><input name="q" class="form-control w-auto d-inline-block" placeholder="Поиск" value="{{ request('q') }}"> <button class="btn btn-outline-success">Найти</button></form>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Название</th><th>Категория / подкатегория</th><th>Статус</th><th></th></tr>
    @foreach($services as $s)
        <tr><td>{{ $s->name }}</td><td class="small">{{ $s->subcategory->category->name }} / {{ $s->subcategory->name }}</td>
            <td>@if($s->is_active)<span class="badge text-bg-success">Активен</span>@else<span class="badge text-bg-secondary">Неактивен</span>@endif</td>
            <td class="text-nowrap">
                <a href="{{ route('admin.services.edit', $s) }}" class="btn btn-outline-secondary btn-sm">Изменить</a>
                @include('partials.confirm', ['action' => route('admin.services.toggle', $s), 'label' => $s->is_active ? 'Деактивировать' : 'Активировать', 'class' => 'btn-outline-dark', 'text' => 'Изменить статус вида услуги?'])
                @include('partials.confirm', ['action' => route('admin.services.destroy', $s), 'method' => 'DELETE', 'label' => 'Удалить', 'class' => 'btn-outline-danger', 'text' => 'Удалить вид услуги навсегда? Все предложения исполнителей, созданные на его основе, также будут удалены.'])
            </td></tr>
    @endforeach
</table>
{{ $services->links() }}
@endsection
