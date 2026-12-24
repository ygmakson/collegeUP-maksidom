<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'МастерДом') — МастерДом</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🏠 МастерДом</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Главная</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('services') }}">Услуги</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('executors') }}">Исполнители</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('how') }}">Как это работает</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contacts') }}">Контакты</a></li>
            </ul>
            <div class="d-flex gap-2">
                @auth
                    <a class="btn btn-light btn-sm" href="{{ route('cabinet') }}">
                        Личный кабинет
                        @php $unread = \App\Models\Notice::where('user_id', auth()->id())->whereNull('read_at')->count(); @endphp
                        @if($unread > 0)
                            <span class="badge text-bg-danger">{{ $unread }}</span>
                        @endif
                    </a>
                    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm">Выйти</button></form>
                @else
                    <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Войти</a>
                    <a class="btn btn-light btn-sm" href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-4">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
    </div>
    @yield('content')
</main>

<footer class="bg-dark text-white-50 py-3">
    <div class="container d-flex flex-wrap justify-content-between small">
        <span>© {{ date('Y') }} МастерДом — заказ строительных и ремонтных услуг</span>
        <a class="link-light" href="{{ route('contacts') }}">Контакты</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
