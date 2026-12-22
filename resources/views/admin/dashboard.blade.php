@extends('layouts.cabinet')
@section('title', 'Статистика')
@section('cabinet')
<div class="d-flex flex-wrap justify-content-between mb-3">
    <h1 class="h4 mb-0">Статистика платформы</h1>
    <form method="get"><select name="period" class="form-select" onchange="this.form.submit()">
        @foreach($periods as $k => $v)<option value="{{ $k }}" @selected($period === $k)>{{ $v }}</option>@endforeach</select></form>
</div>
<div class="row g-3 mb-4">
    @foreach($stats as $name => $value)
        <div class="col-6 col-md-4"><div class="card shadow-sm h-100"><div class="card-body"><div class="small text-muted">{{ $name }}</div><div class="fs-3 fw-bold text-success">{{ $value }}</div></div></div></div>
    @endforeach
</div>
<div class="row g-3">
    <div class="col-md-6"><div class="card shadow-sm"><div class="card-body"><h2 class="h6">Заявки по статусам</h2><canvas id="c1"></canvas></div></div></div>
    <div class="col-md-6"><div class="card shadow-sm"><div class="card-body"><h2 class="h6">Заявки по месяцам</h2><canvas id="c2"></canvas></div></div></div>
    <div class="col-12"><div class="card shadow-sm"><div class="card-body"><h2 class="h6">Популярные категории (завершённые заказы)</h2><canvas id="c3" height="90"></canvas></div></div></div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('c1'), {type: 'doughnut', data: {labels: @json($byStatus->keys()), datasets: [{data: @json($byStatus->values()), backgroundColor: ['#198754', '#0dcaf0', '#0d6efd', '#ffc107', '#212529', '#6c757d']}]}});
    new Chart(document.getElementById('c2'), {type: 'bar', data: {labels: @json($months->keys()), datasets: [{label: 'Заявок', data: @json($months->values()), backgroundColor: '#198754'}]}, options: {scales: {y: {beginAtZero: true, ticks: {precision: 0}}}}});
    new Chart(document.getElementById('c3'), {type: 'bar', data: {labels: @json($popular->pluck('name')), datasets: [{label: 'Завершено', data: @json($popular->pluck('done')), backgroundColor: '#146c43'}]}, options: {indexAxis: 'y', scales: {x: {beginAtZero: true, ticks: {precision: 0}}}}});
</script>
@endpush
