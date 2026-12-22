@php
    $colors = ['Открыта' => 'success', 'Выбор исполнителя' => 'info', 'В работе' => 'primary', 'На проверке' => 'warning', 'Завершена' => 'dark',
        'Отменена' => 'secondary', 'Ожидает рассмотрения' => 'warning', 'Принято' => 'success', 'Отклонено' => 'danger', 'Отозвано' => 'secondary',
        'Запланирован' => 'secondary', 'Выполнен' => 'success', 'На доработке' => 'danger', 'Новое' => 'info', 'В обработке' => 'primary',
        'Ожидает ответа пользователя' => 'warning', 'Решено' => 'success', 'Закрыто' => 'secondary', 'Черновик' => 'secondary',
        'На модерации' => 'warning', 'Одобрен' => 'success', 'Отклонён' => 'danger', 'Заблокирован' => 'danger'];
@endphp
<span class="badge text-bg-{{ $colors[$text] ?? 'secondary' }}">{{ $text }}</span>
