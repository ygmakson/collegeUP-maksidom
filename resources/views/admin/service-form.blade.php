@extends('layouts.cabinet')
@section('title', 'Вид услуги')
@section('cabinet')
<h1 class="h4 mb-3">{{ $service ? 'Редактирование вида услуги' : 'Новый вид услуги' }}</h1>
<form method="post" class="card shadow-sm" action="{{ $service ? route('admin.services.update', $service) : route('admin.services.store') }}"><div class="card-body">
    @csrf @if($service) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Название</label><input name="name" class="form-control" value="{{ old('name', $service->name ?? '') }}" required></div>
    <div class="mb-3"><label class="form-label">Описание</label><textarea name="description" rows="3" class="form-control" required>{{ old('description', $service->description ?? '') }}</textarea></div>
    <div class="mb-3"><label class="form-label">Подкатегория</label><select name="subcategory_id" class="form-select" required>
        @foreach($subcategories as $s)<option value="{{ $s->id }}" @selected(old('subcategory_id', $service->subcategory_id ?? '') == $s->id)>{{ $s->category->name }} / {{ $s->name }}</option>@endforeach</select></div>
    @if($service)<div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="a" @checked(old('is_active', $service->is_active))><label class="form-check-label" for="a">Активен</label></div>@endif
    <button class="btn btn-success">Сохранить</button> <a href="{{ route('admin.services') }}" class="btn btn-outline-secondary">Отмена</a>
</div></form>
@endsection
