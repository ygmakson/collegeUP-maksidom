{{-- Заголовок страницы. Параметры: title, sub (необязательно) --}}
<div class="border-start border-success border-4 ps-3 mb-4">
    <h1 class="h3 mb-0">{{ $title }}</h1>
    @isset($sub)<div class="text-muted">{{ $sub }}</div>@endisset
</div>
