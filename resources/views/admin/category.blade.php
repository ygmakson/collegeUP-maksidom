@extends('layouts.cabinet')
@section('title', $category->name)
@section('cabinet')
<a href="{{ route('admin.categories') }}" class="small">← Категории</a>
<h1 class="h4 mt-2">{{ $category->name }} @unless($category->is_active)<span class="badge text-bg-secondary">неактивна</span>@endunless</h1>
<p class="text-muted">{{ $category->description }}</p>
<h2 class="h5">Подкатегории</h2>
<form method="post" action="{{ route('admin.sub.store', $category) }}" class="row g-2 mb-3">@csrf
    <div class="col-md-4"><input name="name" class="form-control" placeholder="Название" required></div>
    <div class="col-md-5"><input name="description" class="form-control" placeholder="Описание"></div>
    <div class="col-md-3 d-grid"><button class="btn btn-success">Добавить</button></div>
</form>
@foreach($category->subcategories as $s)
    <div class="card mb-2"><div class="card-body py-2">
        <form method="post" action="{{ route('admin.sub.update', $s) }}" class="row g-2 align-items-center">@csrf @method('PUT')
            <div class="col-md-3"><input name="name" class="form-control form-control-sm" value="{{ $s->name }}" required></div>
            <div class="col-md-4"><input name="description" class="form-control form-control-sm" value="{{ $s->description }}"></div>
            <div class="col-md-2"><div class="form-check"><input type="checkbox" class="form-check-input" name="is_active" value="1" @checked($s->is_active)><label class="form-check-label small">Активна</label></div></div>
            <div class="col-md-3"><button class="btn btn-dark btn-sm">Сохранить</button></div>
        </form>
        <div class="d-flex justify-content-between mt-1"><span class="small text-muted">Видов услуг: {{ $s->services->count() }}</span>
            @include('partials.confirm', ['action' => route('admin.sub.destroy', $s), 'method' => 'DELETE', 'label' => 'Удалить', 'text' => 'Удалить подкатегорию? Если есть связанные записи, она будет деактивирована.'])</div>
    </div></div>
@endforeach
@endsection
