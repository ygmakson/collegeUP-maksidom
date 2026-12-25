@extends('layouts.cabinet')
@section('title', 'Профиль исполнителя')
@section('cabinet')
<h1 class="h4 mb-3">Профиль исполнителя @include('partials.badge', ['text' => $user->moderation])</h1>
@if($user->moderation === 'Отклонён')<div class="alert alert-danger"><b>Профиль отклонён:</b> {{ $user->reject_reason }}. Исправьте и отправьте на модерацию повторно.</div>@endif
@if($user->moderation === 'Заблокирован')<div class="alert alert-danger"><b>Деятельность приостановлена:</b> {{ $user->reject_reason }}</div>@endif
@if($user->moderation === 'На модерации')<div class="alert alert-info">Профиль на проверке. Предложения станут доступны после одобрения.</div>@endif
@if($user->moderation === 'Черновик')<div class="alert alert-warning">Заполните профиль и отправьте на модерацию — до одобрения отправлять предложения нельзя.</div>@endif

<form method="post" action="{{ route('executor.profile.update') }}" enctype="multipart/form-data" class="card shadow-sm mb-3"><div class="card-body">
    @csrf @method('PUT')
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">ФИО</label><input name="fio" class="form-control" value="{{ old('fio', $user->fio) }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Телефон</label><input name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required></div></div>
    <div class="mb-3"><label class="form-label">Название организации (необязательно)</label><input name="organization" class="form-control" value="{{ old('organization', $user->organization) }}"></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Город</label><input name="city" class="form-control" value="{{ old('city', $user->city) }}" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Основная категория</label>
            <select name="category_id" class="form-select">@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $user->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    </div>
    <div class="mb-3"><label class="form-label">Описание деятельности</label><textarea name="description" rows="4" class="form-control" required>{{ old('description', $user->description) }}</textarea></div>
    <div class="mb-3"><label class="form-label">Контактная информация</label><textarea name="contacts" rows="2" class="form-control" required>{{ old('contacts', $user->contacts) }}</textarea></div>
    <div class="mb-3"><label class="form-label">Фото профиля</label>
        @if($user->photo)<div class="mb-1"><img src="{{ asset('storage/' . $user->photo) }}" width="80" height="80" class="rounded object-fit-cover" alt=""></div>@endif
        <input type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control"></div>
    <button class="btn btn-success">Сохранить</button>
</div></form>

@if(in_array($user->moderation, ['Черновик', 'Отклонён']))
    <form method="post" action="{{ route('executor.submit') }}" class="mb-4">@csrf<button class="btn btn-primary">Отправить на модерацию</button></form>
@endif

<h2 class="h5">Портфолио</h2>
<form method="post" action="{{ route('executor.portfolio.add') }}" enctype="multipart/form-data" class="row g-2 mb-3">@csrf
    <div class="col-md-4"><input name="title" class="form-control" placeholder="Подпись"></div>
    <div class="col-md-5"><input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control" required></div>
    <div class="col-md-3 d-grid"><button class="btn btn-outline-success">Добавить фото</button></div>
</form>
<div class="row g-2">
    @forelse($user->portfolio as $p)
        <div class="col-6 col-md-4"><img src="{{ asset('storage/' . $p->image) }}" class="img-fluid rounded mb-1" alt=""><div class="small">{{ $p->title }}</div>
            @include('partials.confirm', ['action' => route('executor.portfolio.delete', $p), 'method' => 'DELETE', 'label' => 'Удалить', 'text' => 'Удалить фото?'])</div>
    @empty<p class="text-muted">Портфолио пусто.</p>@endforelse
</div>
@endsection
