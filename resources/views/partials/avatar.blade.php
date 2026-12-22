{{-- Аватар: фото или первые буквы ФИО. Параметр: $user --}}
@if($user->photo)
    <img src="{{ asset('storage/' . $user->photo) }}" width="64" height="64" class="rounded-circle object-fit-cover" alt="">
@else
    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white fw-bold p-3">
        {{ collect(explode(' ', $user->fio))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
    </span>
@endif
