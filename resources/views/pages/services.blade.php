@extends('layouts.app')
@section('title', 'Услуги')
@section('content')
<div class="container">
    @include('partials.title', ['title' => 'Каталог услуг', 'sub' => 'Выберите вид работ и найдите исполнителя'])
    <form method="get" class="card shadow-sm mb-4"><div class="card-body"><div class="row g-2">
        <div class="col-md-4"><input name="q" class="form-control" placeholder="Название или ключевые слова" value="{{ request('q') }}"></div>
        <div class="col-md-4"><select name="category_id" id="cat" class="form-select"><option value="">Все категории</option>
            @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><select name="subcategory_id" id="sub" class="form-select"><option value="">Все подкатегории</option>
            @foreach($subcategories as $s)<option value="{{ $s->id }}" data-cat="{{ $s->category_id }}" @selected(request('subcategory_id') == $s->id)>{{ $s->name }}</option>@endforeach</select></div>
        <div class="col-md-4"><input name="city" class="form-control" placeholder="Город" value="{{ request('city') }}"></div>
        <div class="col-md-2"><input type="number" name="min_price" class="form-control" placeholder="Цена от" value="{{ request('min_price') }}"></div>
        <div class="col-md-2"><input type="number" name="max_price" class="form-control" placeholder="Цена до" value="{{ request('max_price') }}"></div>
        <div class="col-md-4 d-flex gap-2"><button class="btn btn-success flex-fill">Применить</button><a href="{{ route('services') }}" class="btn btn-outline-secondary">Сброс</a></div>
    </div></div></form>

    <div class="row g-3">
        @forelse($services as $s)
            @php
                $offers = $s->executorServices->filter(fn ($x) => $x->user->moderation == 'Одобрен' && !$x->user->is_blocked);
                $photo = optional($offers->whereNotNull('photo')->first())->photo;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="ratio ratio-16x9 bg-light">
                        @if($photo)<img src="{{ asset('storage/' . $photo) }}" class="card-img-top object-fit-cover" alt="">
                        @else<div class="d-flex align-items-center justify-content-center text-muted">Нет фото</div>@endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="small text-muted">{{ $s->subcategory->category->name }} / {{ $s->subcategory->name }}</div>
                        <h2 class="h6"><a href="{{ route('service', $s) }}" class="text-decoration-none">{{ $s->name }}</a></h2>
                        <p class="small text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($s->description, 90) }}</p>
                        <div class="d-flex justify-content-between small">
                            <b>{{ $offers->min('price') ? 'от ' . number_format($offers->min('price'), 0, ',', ' ') . ' ₽' : 'цена не указана' }}</b>
                            <span>Исполнителей: {{ $offers->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty<p class="text-muted">Ничего не найдено.</p>@endforelse
    </div>
    <div class="mt-3">{{ $services->links() }}</div>
</div>
@endsection
@push('scripts')
<script>
    // в списке подкатегорий оставляем только подкатегории выбранной категории
    var cat = document.getElementById('cat'), sub = document.getElementById('sub');
    function filterSubs() { for (var o of sub.options) { if (o.value) o.hidden = cat.value && o.dataset.cat !== cat.value; } }
    cat.addEventListener('change', function () { sub.value = ''; filterSubs(); });
    filterSubs();
</script>
@endpush
