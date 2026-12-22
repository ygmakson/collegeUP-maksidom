@extends('layouts.cabinet')
@section('title', 'Мои предложения')
@section('cabinet')
<h1 class="h4 mb-3">Мои предложения</h1>
<table class="table bg-white shadow-sm align-middle">
    <tr><th>Заявка</th><th>Стоимость</th><th>Срок</th><th>Дата</th><th>Статус</th></tr>
    @forelse($offers as $o)
        <tr><td><a href="{{ route('work.available.show', $o->order) }}">{{ $o->order->title }}</a></td><td>{{ number_format($o->price, 0, ',', ' ') }} ₽</td><td>{{ $o->days }} дн.</td><td>{{ $o->created_at->format('d.m.Y') }}</td><td>@include('partials.badge', ['text' => $o->status])</td></tr>
    @empty<tr><td colspan="5" class="text-muted">Предложений нет.</td></tr>@endforelse
</table>
{{ $offers->links() }}
@endsection
