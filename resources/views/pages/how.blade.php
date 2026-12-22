@extends('layouts.app')
@section('title', 'Как это работает')
@section('content')
<div class="container">
    @include('partials.title', ['title' => 'Как это работает', 'sub' => 'Два сценария: заказчик и исполнитель'])
    @php
        $blocks = [
            ['Заказчик', 'success', [['👤','Регистрация','Выберите тип «Заказчик» и заполните форму.'],['📝','Заявка','Опишите работы, срок, бюджет, добавьте фото.'],['💬','Предложения','Исполнители присылают цену и сроки.'],['👷','Выбор','Примите одно из предложений.'],['📋','Этапы','Подтверждайте этапы или возвращайте на доработку.'],['✅','Приёмка','Подтвердите завершение заказа.'],['⭐','Отзыв','Оцените исполнителя от 1 до 5.']]],
            ['Исполнитель', 'primary', [['👷','Регистрация','Выберите тип «Исполнитель», город и категорию.'],['💻','Профиль','Описание, контакты, фото, портфолио.'],['🛡','Модерация','Отправьте профиль на проверку администратору.'],['💼','Услуги','Добавьте услуги из справочника с ценой.'],['📨','Отклик','Отправляйте предложения по подходящим заявкам.'],['🔨','Этапы','Создавайте этапы и отправляйте на проверку.'],['📤','Сдача','Отправьте заказ на итоговую проверку.']]],
        ];
    @endphp
    @foreach($blocks as [$name, $color, $steps])
        <div class="card border-{{ $color }} shadow-sm mb-4">
            <div class="card-header text-bg-{{ $color }} fw-bold">{{ $name }}</div>
            <div class="card-body"><div class="row g-3 row-cols-2 row-cols-md-4">
                @foreach($steps as $i => [$icon, $t, $d])
                    <div class="col"><div class="text-center border rounded-3 h-100 p-2"><div class="fs-2">{{ $icon }}</div><div class="fw-semibold small">{{ $i + 1 }}. {{ $t }}</div><div class="small text-muted">{{ $d }}</div></div></div>
                @endforeach
            </div></div>
        </div>
    @endforeach
    <div class="text-center"><a class="btn btn-success" href="{{ route('register') }}">Зарегистрироваться</a></div>
</div>
@endsection
