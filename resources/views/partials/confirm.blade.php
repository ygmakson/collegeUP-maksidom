{{-- Кнопка с подтверждением. Параметры: action, label, text (вопрос), class, method, reason (true — спросить причину) --}}
<form method="post" action="{{ $action }}" class="d-inline"
      onsubmit="@if(!empty($reason)) var r = prompt('{{ $text ?? 'Укажите причину' }}'); if (!r) { return false; } this.reason.value = r; @else return confirm('{{ $text ?? 'Вы уверены?' }}'); @endif">
    @csrf
    @if(!empty($method)) @method($method) @endif
    @if(!empty($reason))<input type="hidden" name="reason">@endif
    <button class="btn {{ $class ?? 'btn-outline-danger' }} btn-sm">{{ $label }}</button>
</form>
