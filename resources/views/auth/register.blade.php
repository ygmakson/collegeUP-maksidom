@extends('layouts.app')
@section('title', 'Регистрация')
@section('content')
<div class="container"><div class="col-lg-7 mx-auto">
    <form method="post" action="{{ url('/register') }}" class="card shadow-sm"><div class="card-body">
        @csrf
        <h1 class="h4 mb-3">Регистрация</h1>
        <div class="mb-3">
            <label class="form-label">Тип аккаунта</label><br>
            <div class="btn-group">
                <input type="radio" class="btn-check" name="role" id="r1" value="customer" @checked(old('role', 'customer') === 'customer')><label class="btn btn-outline-success" for="r1">Заказчик</label>
                <input type="radio" class="btn-check" name="role" id="r2" value="executor" @checked(old('role') === 'executor')><label class="btn btn-outline-success" for="r2">Исполнитель</label>
            </div>
        </div>
        <div class="mb-3"><label class="form-label">ФИО (кириллица, пробел, тире)</label><input name="fio" class="form-control @error('fio') is-invalid @enderror" value="{{ old('fio') }}"></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Логин (латиница, цифры, тире)</label><input name="login" class="form-control @error('login') is-invalid @enderror" value="{{ old('login') }}"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Телефон (цифры)</label><input name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}"></div>
        </div>
        <div class="mb-3"><label class="form-label">Email</label><input name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"></div>
        <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Пароль (от 6 символов)</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror"></div>
            <div class="col-md-6 mb-3"><label class="form-label">Повтор пароля</label><input type="password" name="password_repeat" class="form-control @error('password_repeat') is-invalid @enderror"></div>
        </div>

        <div id="executor" class="d-none">
            <div class="mb-3"><label class="form-label">Название организации (необязательно)</label><input name="organization" class="form-control" value="{{ old('organization') }}"></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Город</label><input name="city" class="form-control @error('city') is-invalid @enderror" value="{{ old('city') }}"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Основная категория</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror"><option value="">— выберите —</option>
                        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
            </div>
        </div>

        <div class="form-check mb-3"><input type="checkbox" class="form-check-input @error('rules') is-invalid @enderror" name="rules" value="1" id="rules" @checked(old('rules'))><label class="form-check-label" for="rules">Согласен с правилами использования платформы</label></div>
        <button class="btn btn-success w-100">Зарегистрироваться</button>
    </div></form>
</div></div>
@endsection
@push('scripts')
<script>
    // поля исполнителя показываем, только если выбран «Исполнитель»
    function toggle() { document.getElementById('executor').classList.toggle('d-none', !document.getElementById('r2').checked); }
    document.querySelectorAll('input[name=role]').forEach(i => i.addEventListener('change', toggle));
    toggle();
</script>
@endpush
