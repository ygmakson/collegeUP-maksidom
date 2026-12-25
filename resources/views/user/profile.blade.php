@extends('layouts.cabinet')
@section('title', 'Личные данные')
@section('cabinet')
<h1 class="h4 mb-3">Личные данные</h1>
<form method="post" action="{{ route('profile.update') }}" class="card shadow-sm"><div class="card-body">
    @csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Логин</label><input class="form-control" value="{{ auth()->user()->login }}" disabled></div>
    <div class="mb-3"><label class="form-label">ФИО</label><input name="fio" class="form-control" value="{{ old('fio', auth()->user()->fio) }}"></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Телефон</label><input name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label">Email</label><input name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}"></div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Новый пароль (если нужно)</label><input type="password" name="password" class="form-control"></div>
        <div class="col-md-6 mb-3"><label class="form-label">Повтор пароля</label><input type="password" name="password_repeat" class="form-control"></div>
    </div>
    <button class="btn btn-success">Сохранить</button>
</div></form>
<hr class="my-4">
<h2 class="h5 mb-3">Мои сообщения с сайта</h2>
@forelse($contacts as $contact)
    <div class="card shadow-sm mb-2">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <b>{{ $contact->subject }}</b>
                <span class="small text-muted">{{ $contact->created_at->format('d.m.Y H:i') }}</span>
            </div>
            <div class="small text-muted mb-2">{{ $contact->is_read ? 'Просмотрено администратором' : 'Ожидает просмотра' }}</div>
            <div>{!! nl2br(e($contact->message)) !!}</div>
        </div>
    </div>
@empty
    <p class="text-muted">Вы ещё не отправляли сообщения через страницу «Контакты».</p>
@endforelse
{{ $contacts->links() }}
@endsection
