# МастерДом (упрощённая версия) — установка

Нужны: PHP 8.2+, Composer, MySQL (Open Server Panel подойдёт).

1. Создайте чистый Laravel:
   `composer create-project laravel/laravel masterdom`
2. Скопируйте из этого архива папки `app`, `database`, `lang`, `resources`, `routes` в папку проекта с заменой файлов.
3. Удалите `database/factories/UserFactory.php`. Файл `database/seeders/DatabaseSeeder.php` тоже должен быть из архива (в нём создаётся только администратор, у стандартного сидера Laravel поле `name`, которого в нашей таблице нет).
4. В `.env`:
   ```
   APP_LOCALE=ru
   APP_FALLBACK_LOCALE=ru
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=masterdom
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Создайте пустую базу `masterdom` (utf8mb4).
5. Команды:
   ```
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

## Входы
- Админ-панель `/admin`: логин `masterdom`, пароль `masterdom`
- Сидер создаёт только администратора. Остальное: категории, подкатегории и виды услуг админ добавляет сам в панели, заказчики и исполнители регистрируются на сайте (исполнителя одобряет админ).

## Примечания
- Bootstrap 5 и Chart.js подключены по CDN (нужен интернет).
- Одна миграция — одна таблица (15 файлов + users). Миграция `sessions` включена.
- Без middleware: проверка роли в начале каждого метода контроллера. Без SoftDeletes, без load/with. В моделях только связи.
- Статусы хранятся в базе обычными русскими строками.
- Контроллеры: PageController, UserController, NoticeController, OrderController, ExecutorController, WorkController, TicketController, AdminController, CategoryController.
