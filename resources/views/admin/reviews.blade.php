@extends('layouts.cabinet')
@section('title', 'Отзывы')
@section('cabinet')
<h1 class="h4 mb-3">Отзывы</h1>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-3"><select name="rating" class="form-select"><option value="">Любая оценка</option>@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected(request('rating') == $i)>{{ $i }}</option>@endfor</select></div>
    <div class="col-md-3"><select name="executor_id" class="form-select"><option value="">Все исполнители</option>@foreach($executors as $e)<option value="{{ $e->id }}" @selected(request('executor_id') == $e->id)>{{ $e->fio }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}"></div>
    <div class="col-md-2"><input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}"></div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-success">Фильтр</button></div>
</form>
@forelse($reviews as $r)
    <div class="card mb-2 {{ $r->is_hidden ? 'border-danger' : '' }}"><div class="card-body py-2">
        <div class="d-flex justify-content-between"><div><b>{{ $r->customer->fio }}</b> → {{ $r->executor->fio }} <span class="text-warning">{{ str_repeat('★', $r->rating) }}</span></div><span class="small text-muted">{{ $r->created_at->format('d.m.Y') }}</span></div>
        <div>{{ $r->comment }}</div>
        @if($r->is_hidden)<div class="small text-danger">Скрыт: {{ $r->hidden_reason }}</div>@endif
        <div class="mt-1">
            @if($r->is_hidden)@include('partials.confirm', ['action' => route('admin.reviews.restore', $r), 'label' => 'Восстановить', 'class' => 'btn-success', 'text' => 'Восстановить отзыв?'])
            @else @include('partials.confirm', ['action' => route('admin.reviews.hide', $r), 'label' => 'Скрыть', 'reason' => true, 'text' => 'Причина скрытия отзыва']) @endif
        </div>
    </div></div>
@empty<p class="text-muted">Отзывов нет.</p>@endforelse
{{ $reviews->links() }}
@endsection
