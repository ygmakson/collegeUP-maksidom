@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="list-group shadow-sm">
                @foreach($cabinetMenu as [$name, $title])
                    <a class="list-group-item list-group-item-action {{ request()->url() === route($name) ? 'active bg-success border-success' : '' }}" href="{{ route($name) }}">
                        {{ $title }}
                        @if($name === 'notices.index')
                            @if($unreadNotices > 0)
                                <span class="badge text-bg-danger float-end">{{ $unreadNotices }}</span>
                            @endif
                        @endif
                    </a>
                @endforeach
            </div>
            @if(auth()->user()->is_blocked)<div class="alert alert-danger mt-3 small">Аккаунт заблокирован: {{ auth()->user()->block_reason }}</div>@endif
        </div>
        <div class="col-lg-9">@yield('cabinet')</div>
    </div>
</div>
@endsection
