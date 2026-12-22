@extends('layouts.cabinet')
@section('title', 'Услуга')
@section('cabinet')
<h1 class="h4 mb-3">{{ $item ? 'Изменение услуги' : 'Новая услуга' }}</h1>
<form method="post" enctype="multipart/form-data" class="card shadow-sm" action="{{ $item ? route('executor.services.update', $item) : route('executor.services.store') }}"><div class="card-body">
    @csrf @if($item) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Вид услуги (из справочника)</label>
        @if($item)<input class="form-control" value="{{ $item->service->name }}" disabled>
        @else<select name="service_id" class="form-select" required><option value="">— выберите —</option>
            @foreach($list as $s)<option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>{{ $s->subcategory->category->name }} / {{ $s->subcategory->name }} — {{ $s->name }}</option>@endforeach</select>@endif</div>
    <div class="mb-3"><label class="form-label">Описание</label><textarea name="description" rows="4" class="form-control" required>{{ old('description', $item->description ?? '') }}</textarea></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Минимальная стоимость, ₽</label><input type="number" min="0" step="0.01" name="price" class="form-control" value="{{ old('price', $item->price ?? '') }}" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Единица измерения</label>
            <select name="unit" class="form-select">@foreach($units as $u)<option @selected(old('unit', $item->unit ?? '') === $u)>{{ $u }}</option>@endforeach</select></div>
    </div>
    <div class="mb-3"><label class="form-label">Фото</label>
        @if($item && $item->photo)<div class="mb-1"><img src="{{ asset('storage/' . $item->photo) }}" height="80" class="rounded" alt=""></div>@endif
        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control"></div>
    <button class="btn btn-success">Сохранить</button> <a href="{{ route('executor.services') }}" class="btn btn-outline-secondary">Отмена</a>
</div></form>
@endsection
