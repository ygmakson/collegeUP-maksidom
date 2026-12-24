@extends('layouts.cabinet')
@section('title', 'Доступные заявки')
@section('cabinet')
<h1 class="h4 mb-3">Доступные заявки</h1>
<form method="get" class="card shadow-sm mb-3"><div class="card-body"><div class="row g-2">
    <div class="col-md-4"><select name="category_id" id="cat" class="form-select"><option value="">Все категории</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><select name="subcategory_id" id="sub" class="form-select"><option value="">Все подкатегории</option>@foreach($subcategories as $s)<option value="{{ $s->id }}" data-cat="{{ $s->category_id }}" @selected(request('subcategory_id') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><input name="city" class="form-control" placeholder="Город" value="{{ request('city') }}"></div>
    <div class="col-md-3"><input type="number" name="budget_from" class="form-control" placeholder="Бюджет от" value="{{ request('budget_from') }}"></div>
    <div class="col-md-3"><input type="number" name="budget_to" class="form-control" placeholder="Бюджет до" value="{{ request('budget_to') }}"></div>
    <div class="col-md-3"><input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"></div>
    <div class="col-md-3"><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
    <div class="col-12 d-flex gap-2"><button class="btn btn-success">Применить</button><a href="{{ route('work.available') }}" class="btn btn-outline-secondary">Сброс</a></div>
</div></div></form>
@forelse($orders as $o)
    <div class="card shadow-sm mb-2"><div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        @if($firstPhoto = ((json_decode($o->photos ?? '[]', true) ?? [])[0] ?? null))
            <img src="{{ asset('storage/' . $firstPhoto) }}" class="rounded" style="width: 110px; height: 80px; object-fit: cover;" alt="Фото заявки">
        @endif
        <div class="flex-grow-1"><a class="fw-semibold" href="{{ route('work.available.show', $o) }}">{{ $o->title }}</a>
            <div class="small text-muted">{{ $o->category->name }} / {{ $o->subcategory->name }} · {{ $o->city }} · {{ $o->created_at->format('d.m.Y') }}</div></div>
        <div class="fw-bold">{{ number_format($o->budget_min, 0, ',', ' ') }}–{{ number_format($o->budget_max, 0, ',', ' ') }} ₽</div>
    </div></div>
@empty<p class="text-muted">Открытых заявок нет.</p>@endforelse
{{ $orders->links() }}
@endsection
@push('scripts')
<script>
    var cat = document.getElementById('cat'), sub = document.getElementById('sub');
    function filterSubs() { for (var o of sub.options) { if (o.value) o.hidden = cat.value && o.dataset.cat !== cat.value; } }
    cat.addEventListener('change', function () { sub.value = ''; filterSubs(); });
    filterSubs();
</script>
@endpush
