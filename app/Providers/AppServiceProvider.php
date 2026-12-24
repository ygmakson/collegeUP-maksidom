<?php

namespace App\Providers;

use App\Models\Notice;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Paginator::useBootstrapFive(); // пагинация в стиле Bootstrap

        View::composer('layouts.app', function ($view) {
            $unreadNotices = auth()->check()
                ? Notice::where('user_id', auth()->id())->whereNull('read_at')->count()
                : 0;
            $view->with('unreadNotices', $unreadNotices);
        });

        View::composer('layouts.cabinet', function ($view) {
            $user = auth()->user();
            $role = $user->role;
            if ($role === 'admin') {
                $cabinetMenu = [['admin.users', 'Пользователи'], ['admin.stats', 'Статистика'], ['admin.executors', 'Модерация исполнителей'],
                    ['admin.orders', 'Заявки'], ['admin.reviews', 'Отзывы'], ['admin.tickets', 'Обращения'], ['admin.contacts', 'Сообщения с сайта'],
                    ['admin.categories', 'Категории'], ['admin.services', 'Виды услуг']];
            } elseif ($role === 'executor') {
                $cabinetMenu = [['executor.profile', 'Профиль и портфолио'], ['executor.services', 'Мои услуги'], ['work.available', 'Доступные заявки'],
                    ['work.offers', 'Мои предложения'], ['work.orders', 'Мои заказы'], ['executor.reviews', 'Отзывы и рейтинг'],
                    ['tickets.index', 'Обращения'], ['profile', 'Личные данные'], ['notices.index', 'Уведомления']];
            } else {
                $cabinetMenu = [['orders.index', 'Мои заявки'], ['orders.create', 'Создать заявку'], ['tickets.index', 'Обращения'],
                    ['profile', 'Личные данные'], ['notices.index', 'Уведомления']];
            }
            $view->with('cabinetMenu', $cabinetMenu);
            $view->with('unreadNotices', Notice::where('user_id', $user->id)->whereNull('read_at')->count());
        });
    }
}
