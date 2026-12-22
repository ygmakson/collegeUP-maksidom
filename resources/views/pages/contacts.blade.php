@extends('layouts.app')
@section('title', 'Контакты')
@section('content')
<div class="container">
    @include('partials.title', ['title' => 'Контакты'])
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm mb-3"><div class="card-body">
                <p class="mb-1"><b>Адрес:</b> г. Москва, ул. Тверская, д. 1</p>
                <p class="mb-1"><b>Email:</b> info@masterdom.local</p>
                <p class="mb-0"><b>Телефон:</b> 8 (800) 000-00-00</p>
            </div></div>
            <div class="ratio ratio-16x9 shadow-sm">
                <iframe src="https://www.openstreetmap.org/export/embed.html?bbox=37.60%2C55.75%2C37.64%2C55.77&amp;layer=mapnik&amp;marker=55.7575%2C37.6155" title="Карта"></iframe>
            </div>
        </div>
        <div class="col-lg-6">
            <form method="post" action="{{ route('contacts.send') }}" class="card shadow-sm"><div class="card-body">
                @csrf
                <h2 class="h5">Напишите нам</h2>
                <div class="mb-3"><label class="form-label">Имя</label><input name="name" class="form-control" value="{{ old('name', auth()->user()->fio ?? '') }}" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required></div>
                <div class="mb-3"><label class="form-label">Тема</label><input name="subject" class="form-control" value="{{ old('subject') }}" required></div>
                <div class="mb-3"><label class="form-label">Сообщение</label><textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea></div>
                <button class="btn btn-success">Отправить</button>
            </div></form>
        </div>
    </div>
</div>
@endsection
