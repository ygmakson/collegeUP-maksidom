@extends('layouts.cabinet')
@section('title', 'Категория')
@section('cabinet')
<h1 class="h4 mb-3">{{ $category ? 'Редактирование категории' : 'Новая категория' }}</h1>
<form method="post" enctype="multipart/form-data" class="card shadow-sm" action="{{ $category ? route('admin.categories.update', $category) : route('admin.categories.store') }}"><div class="card-body">
    @csrf @if($category) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Название</label><input name="name" class="form-control" value="{{ old('name', $category->name ?? '') }}" required></div>
    <div class="mb-3"><label class="form-label">Описание</label><textarea name="description" rows="3" class="form-control">{{ old('description', $category->description ?? '') }}</textarea></div>
    <div class="mb-3"><label class="form-label">Изображение</label>
        @if($category && $category->image)<div><img src="{{ asset('storage/' . $category->image) }}" height="80" class="rounded mb-1" alt=""></div>@endif
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control"></div>
    <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="a" @checked(old('is_active', $category->is_active ?? true))><label class="form-check-label" for="a">Активна</label></div>
    <button class="btn btn-success">Сохранить</button> <a href="{{ route('admin.categories') }}" class="btn btn-outline-secondary">Отмена</a>
</div></form>
@endsection
