@extends('layouts.cabinet')
@section('title', 'Изменение предложения')
@section('cabinet')
<h1 class="h4 mb-3">Предложение по заявке «{{ $offer->order->title }}»</h1>
<form method="post" action="{{ route('work.offers.update', $offer) }}" class="card shadow-sm"><div class="card-body">@csrf @method('PUT')
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Стоимость, ₽</label><input type="number" min="1" name="price" class="form-control" value="{{ old('price', $offer->price) }}" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Срок, дней</label><input type="number" min="1" name="days" class="form-control" value="{{ old('days', $offer->days) }}" required></div>
    </div>
    <div class="mb-3"><label class="form-label">Описание</label><textarea name="description" rows="3" class="form-control" required>{{ old('description', $offer->description) }}</textarea></div>
    <div class="mb-3"><label class="form-label">Комментарий</label><textarea name="comment" rows="2" class="form-control">{{ old('comment', $offer->comment) }}</textarea></div>
    <button class="btn btn-success">Сохранить</button>
</div></form>
@endsection
