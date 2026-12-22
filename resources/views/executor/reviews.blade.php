@extends('layouts.cabinet')
@section('title', 'Отзывы')
@section('cabinet')
<h1 class="h4 mb-3">Отзывы и рейтинг</h1>
<div class="alert alert-light border">Средний рейтинг: <b>{{ $avg ? number_format($avg, 1) : '—' }}</b> @if($avg)<span class="text-warning">★</span>@endif</div>
@forelse($reviews as $r)
    <div class="card mb-2"><div class="card-body py-2">
        <div class="d-flex justify-content-between"><b>{{ $r->customer->fio }}</b><span class="small text-muted">{{ $r->created_at->format('d.m.Y') }} · «{{ $r->order->title }}»</span></div>
        <div class="text-warning">{{ str_repeat('★', $r->rating) }}</div>{{ $r->comment }}
    </div></div>
@empty<p class="text-muted">Отзывов пока нет.</p>@endforelse
{{ $reviews->links() }}
@endsection
