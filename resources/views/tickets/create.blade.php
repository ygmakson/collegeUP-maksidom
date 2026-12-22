@extends('layouts.cabinet')
@section('title', 'Новое обращение')
@section('cabinet')
<h1 class="h4 mb-3">Новое обращение</h1>
<form method="post" action="{{ route('tickets.store') }}" class="card shadow-sm"><div class="card-body">
    @csrf
    <div class="mb-3"><label class="form-label">Тема</label><input name="subject" class="form-control" value="{{ old('subject') }}" required></div>
    <div class="mb-3"><label class="form-label">Связанный заказ (если есть)</label>
        <select name="order_id" class="form-select"><option value="">— нет —</option>
            @foreach($orders as $o)<option value="{{ $o->id }}" @selected(old('order_id', $order_id) == $o->id)>#{{ $o->id }} {{ $o->title }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Описание проблемы</label><textarea name="description" rows="5" class="form-control" required>{{ old('description') }}</textarea></div>
    <button class="btn btn-success">Отправить</button>
</div></form>
@endsection
