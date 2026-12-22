@extends('layouts.cabinet')
@section('title', 'Заявка')
@section('cabinet')
@php $v = fn ($f) => old($f, $order ? (in_array($f, ['start_date', 'end_date']) ? date('Y-m-d', strtotime($order->$f)) : $order->$f) : ''); @endphp
<h1 class="h4 mb-3">{{ $order ? 'Редактирование заявки' : 'Создание заявки' }}</h1>
<form method="post" enctype="multipart/form-data" class="card shadow-sm" action="{{ $order ? route('orders.update', $order) : route('orders.store') }}"><div class="card-body">
    @csrf @if($order) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Название заявки</label><input name="title" class="form-control" value="{{ $v('title') }}" required></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Категория</label>
            <select name="category_id" id="cat" class="form-select" required><option value="">— выберите —</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected($v('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-6 mb-3"><label class="form-label">Подкатегория</label>
            <select name="subcategory_id" id="sub" class="form-select" required><option value="">— выберите —</option>
                @foreach($subcategories as $s)<option value="{{ $s->id }}" data-cat="{{ $s->category_id }}" @selected($v('subcategory_id') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
    </div>
    <div class="mb-3"><label class="form-label">Подробное описание работ</label><textarea name="description" rows="4" class="form-control" required>{{ $v('description') }}</textarea></div>
    <div class="row">
        <div class="col-md-5 mb-3"><label class="form-label">Город</label><input name="city" class="form-control" value="{{ $v('city') }}" required></div>
        <div class="col-md-7 mb-3"><label class="form-label">Адрес</label><input name="address" class="form-control" value="{{ $v('address') }}" required></div>
    </div>
    <div class="row">
        <div class="col-md-3 mb-3"><label class="form-label">Дата начала</label><input type="date" name="start_date" class="form-control" value="{{ $v('start_date') }}" required></div>
        <div class="col-md-3 mb-3"><label class="form-label">Дата завершения</label><input type="date" name="end_date" class="form-control" value="{{ $v('end_date') }}" required></div>
        <div class="col-md-3 mb-3"><label class="form-label">Бюджет от, ₽</label><input type="number" min="0" name="budget_min" class="form-control" value="{{ $v('budget_min') }}" required></div>
        <div class="col-md-3 mb-3"><label class="form-label">Бюджет до, ₽</label><input type="number" min="0" name="budget_max" class="form-control" value="{{ $v('budget_max') }}" required></div>
    </div>
    <div class="mb-3"><label class="form-label">Фото (JPG, PNG, WEBP, до 5 МБ)</label><input type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control"></div>
    @if($order && json_decode($order->photos ?? '[]', true))
        <div class="d-flex flex-wrap gap-3 mb-3">
            @foreach(json_decode($order->photos ?? '[]', true) as $p)
                <label class="small text-center"><img src="{{ asset('storage/' . $p) }}" height="80" class="rounded d-block"><input type="checkbox" name="remove[]" value="{{ $p }}"> удалить</label>
            @endforeach
        </div>
    @endif
    <button class="btn btn-success">{{ $order ? 'Сохранить' : 'Опубликовать заявку' }}</button>
</div></form>
@endsection
@push('scripts')
<script>
    var cat = document.getElementById('cat'), sub = document.getElementById('sub');
    function filterSubs() { for (var o of sub.options) { if (o.value) o.hidden = o.dataset.cat !== cat.value; } }
    cat.addEventListener('change', function () { sub.value = ''; filterSubs(); });
    filterSubs();
</script>
@endpush
