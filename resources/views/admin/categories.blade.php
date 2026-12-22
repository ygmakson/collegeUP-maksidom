@extends('layouts.cabinet')
@section('title', 'Категории')
@section('cabinet')
<div class="d-flex justify-content-between mb-3"><h1 class="h4 mb-0">Категории услуг</h1><a href="{{ route('admin.categories.create') }}" class="btn btn-success btn-sm">Добавить</a></div>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Название</th><th>Подкатегорий</th><th>Статус</th><th></th></tr>
    @foreach($categories as $c)
        <tr><td><a href="{{ route('admin.categories.show', $c) }}">{{ $c->name }}</a></td><td>{{ $c->subcategories->count() }}</td>
            <td>@if($c->is_active)<span class="badge text-bg-success">Активна</span>@else<span class="badge text-bg-secondary">Неактивна</span>@endif</td>
            <td class="text-nowrap"><a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-outline-secondary btn-sm">Изменить</a>
                @include('partials.confirm', ['action' => route('admin.categories.destroy', $c), 'method' => 'DELETE', 'label' => 'Удалить', 'text' => 'Удалить категорию? Если есть связанные записи, она будет деактивирована.'])</td></tr>
    @endforeach
</table>
{{ $categories->links() }}
@endsection
