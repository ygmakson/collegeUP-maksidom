@extends('layouts.app')
@section('title', ($executor->organization ?: $executor->fio))
@section('content')
<div class="container">
    <div class="card shadow-sm mb-4"><div class="card-body">
        <div class="d-flex flex-wrap gap-3 align-items-center">
            @include('partials.avatar', ['user' => $executor])
            <div>
                <h1 class="h4 mb-1">{{ ($executor->organization ?: $executor->fio) }}</h1>
                <div class="text-muted">{{ $executor->city }} · {{ optional($executor->category)->name }}</div>
                <div>@include('partials.stars', ['value' => $executor->reviews->avg('rating')]) · выполнено заказов: {{ $executor->doneOrders->count() }}</div>
            </div>
        </div>
        <hr>
        <p>{{ $executor->description }}</p>
        <p class="mb-0"><b>Контакты:</b> {!! nl2br(e($executor->contacts)) !!}</p>
    </div></div>

    @guest<div class="alert alert-info">Чтобы договориться с исполнителем, <a href="{{ route('login') }}">войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a> и создайте заявку.</div>@endguest
    @auth @if(auth()->user()->role === 'customer')<a class="btn btn-success mb-4" href="{{ route('orders.create') }}">Создать заявку</a>@endif @endauth

    <h2 class="h5">Услуги</h2>
    <table class="table table-sm bg-white shadow-sm mb-4">
        <tr><th>Услуга</th><th>Описание</th><th class="text-end">Стоимость</th></tr>
        @forelse($executor->executorServices as $s)
            <tr><td><a href="{{ route('service', $s->service) }}">{{ $s->service->name }}</a></td><td>{{ $s->description }}</td><td class="text-end">от {{ number_format($s->price, 0, ',', ' ') }} ₽ / {{ $s->unit }}</td></tr>
        @empty<tr><td colspan="3" class="text-muted">Услуги не добавлены.</td></tr>@endforelse
    </table>

    <h2 class="h5">Портфолио</h2>
    <div class="row g-2 mb-4">
        @forelse($executor->portfolio as $p)
            <div class="col-6 col-md-3"><img src="{{ asset('storage/' . $p->image) }}" class="img-fluid rounded" alt=""><div class="small text-muted">{{ $p->title }}</div></div>
        @empty<p class="text-muted">Портфолио пусто.</p>@endforelse
    </div>

    <h2 class="h5">Отзывы</h2>
    @forelse($reviews as $r)
        <div class="card mb-2"><div class="card-body py-2">
            <div class="d-flex justify-content-between"><b>{{ $r->customer->fio }}</b><span class="small text-muted">{{ $r->created_at->format('d.m.Y') }}</span></div>
            <div class="text-warning">{{ str_repeat('★', $r->rating) }}</div>{{ $r->comment }}
        </div></div>
    @empty<p class="text-muted">Отзывов пока нет.</p>@endforelse
    {{ $reviews->links() }}
</div>
@endsection
