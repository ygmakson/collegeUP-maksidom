@extends('layouts.app')
@section('title', $service->name)
@section('content')
<div class="container">
    <a href="{{ route('services') }}" class="small">← Все услуги</a>
    <h1 class="h3 mt-2">{{ $service->name }}</h1>
    <p class="text-muted">{{ $service->subcategory->category->name }} / {{ $service->subcategory->name }}</p>
    <p>{{ $service->description }}</p>
    <h2 class="h5 mt-4">Кто предлагает эту услугу</h2>
    @forelse($offers as $o)
        <div class="card shadow-sm mb-2"><div class="card-body row align-items-center">
            <div class="col-md-8">
                <a class="fw-semibold" href="{{ route('executor', $o->user) }}">{{ ($o->user->organization ?: $o->user->fio) }}</a>
                <span class="small text-muted"> · {{ $o->user->city }} · </span>@include('partials.stars', ['value' => $o->user->reviews->avg('rating')])
                <div>{{ $o->description }}</div>
            </div>
            <div class="col-md-4 text-md-end fw-bold">от {{ number_format($o->price, 0, ',', ' ') }} ₽ <span class="small text-muted fw-normal">/ {{ $o->unit }}</span></div>
        </div></div>
    @empty<p class="text-muted">Пока никто не предлагает эту услугу.</p>@endforelse
</div>
@endsection
