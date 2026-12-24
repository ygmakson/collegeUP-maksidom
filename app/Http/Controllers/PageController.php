<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\ExecutorService;
use App\Models\Order;
use App\Models\Service;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;

// Публичные страницы: главная, услуги, исполнители, как это работает, контакты
class PageController extends Controller
{
    public function home()
    {
        $categories = Category::where('is_active', true)->get();

        // 4 самые популярные категории — по числу завершённых заказов
        $popularCategories = $categories->sortByDesc(function ($c) {
            return $c->orders->where('status', 'Завершена')->count();
        })->take(4);

        // популярные исполнители: рейтинг, положительные отзывы (4-5), завершённые заказы
        $executors = User::where('role', 'executor')->where('moderation', 'Одобрен')->where('is_blocked', false)->get();
        $executors = $executors->sortByDesc(function ($e) {
            return [$e->reviews->avg('rating') ?? 0, $e->reviews->where('rating', '>=', 4)->count(), $e->doneOrders->count()];
        })->take(4);

        $orders = Order::where('status', 'Открыта')->where('is_blocked', false)->latest()->limit(6)->get();

        return view('pages.home', compact('categories', 'popularCategories', 'executors', 'orders'));
    }

    // каталог видов услуг с фильтрами
    public function services(Request $request)
    {
        $services = Service::where('is_active', true)
            ->whereHas('subcategory', function ($q) {
                $q->where('is_active', true)->whereHas('category', function ($category) {
                    $category->where('is_active', true);
                });
            })
            ->whereHas('executorServices.user', function ($user) {
                $user->where('moderation', 'Одобрен')->where('is_blocked', false);
            });

        if ($request->filled('q')) {
            $word = $request->q;
            $services->where(function ($q) use ($word) {
                $q->where('name', 'like', "%$word%")->orWhere('description', 'like', "%$word%");
            });
        }
        if ($request->filled('category_id')) {
            $services->whereHas('subcategory', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }
        if ($request->filled('subcategory_id')) {
            $services->where('subcategory_id', $request->subcategory_id);
        }
        // город и цена — это свойства предложений исполнителей
        if ($request->filled('city') || $request->filled('min_price') || $request->filled('max_price')) {
            $services->whereHas('executorServices', function ($q) use ($request) {
                if ($request->filled('city')) {
                    $q->whereHas('user', function ($u) use ($request) {
                        $u->where('city', 'like', '%' . $request->city . '%');
                    });
                }
                if ($request->filled('min_price')) {
                    $q->where('price', '>=', $request->min_price);
                }
                if ($request->filled('max_price')) {
                    $q->where('price', '<=', $request->max_price);
                }
            });
        }

        $services = $services->orderBy('name')->paginate(9)->withQueryString();
        $services->getCollection()->transform(function ($service) {
            $offers = $service->executorServices->filter(fn ($offer) => $offer->user->moderation == 'Одобрен' && !$offer->user->is_blocked);
            $service->setAttribute('available_offers', $offers);
            $service->setAttribute('display_photo', optional($offers->whereNotNull('photo')->first())->photo);
            return $service;
        });
        $categories = Category::where('is_active', true)->get();
        $subcategories = Subcategory::where('is_active', true)->get();

        return view('pages.services', compact('services', 'categories', 'subcategories'));
    }

    // страница вида услуги + исполнители, которые её предлагают
    public function service($id)
    {
        $service = Service::findOrFail($id);
        if (!$service->is_active || !$service->subcategory->is_active || !$service->subcategory->category->is_active) {
            abort(404);
        }
        $offers = ExecutorService::where('service_id', $id)->orderBy('price')->get()->filter(function ($o) {
            return $o->user->moderation == 'Одобрен' && !$o->user->is_blocked;
        });
        return view('pages.service', compact('service', 'offers'));
    }

    public function executors(Request $request)
    {
        $executors = User::where('role', 'executor')->where('moderation', 'Одобрен')->where('is_blocked', false);

        if ($request->filled('category_id')) {
            $executors->whereHas('executorServices.service.subcategory', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }
        if ($request->filled('city')) {
            $executors->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('rating')) {
            $executors->whereRaw('(select avg(rating) from reviews where reviews.executor_id = users.id and reviews.is_hidden = 0) >= ?', [$request->rating]);
        }
        if ($request->filled('min_price') || $request->filled('max_price')) {
            $executors->whereHas('executorServices', function ($q) use ($request) {
                if ($request->filled('min_price')) {
                    $q->where('price', '>=', $request->min_price);
                }
                if ($request->filled('max_price')) {
                    $q->where('price', '<=', $request->max_price);
                }
            });
        }

        $executors = $executors->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('pages.executors', compact('executors', 'categories'));
    }

    public function executor($id)
    {
        $user = User::findOrFail($id);
        if ($user->role != 'executor' || $user->moderation != 'Одобрен' || $user->is_blocked) {
            abort(404);
        }
        $reviews = $user->reviews()->latest()->paginate(5);
        return view('pages.executor', ['executor' => $user, 'reviews' => $reviews]);
    }

    public function how()
    {
        $blocks = [
            ['Заказчик', 'success', [['👤','Регистрация','Выберите тип «Заказчик» и заполните форму.'],['📝','Заявка','Опишите работы, срок, бюджет, добавьте фото.'],['💬','Предложения','Исполнители присылают цену и сроки.'],['👷','Выбор','Примите одно из предложений.'],['📋','Этапы','Подтверждайте этапы или возвращайте на доработку.'],['✅','Приёмка','Подтвердите завершение заказа.'],['⭐','Отзыв','Оцените исполнителя от 1 до 5.']]],
            ['Исполнитель', 'primary', [['👷','Регистрация','Выберите тип «Исполнитель», город и категорию.'],['💻','Профиль','Описание, контакты, фото, портфолио.'],['🛡','Модерация','Отправьте профиль на проверку администратору.'],['💼','Услуги','Добавьте услуги из справочника с ценой.'],['📨','Отклик','Отправляйте предложения по подходящим заявкам.'],['🔨','Этапы','Создавайте этапы и отправляйте на проверку.'],['📤','Сдача','Отправьте заказ на итоговую проверку.']]],
        ];
        return view('pages.how', compact('blocks'));
    }

    public function contacts()
    {
        return view('pages.contacts');
    }

    public function contactSend(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|max:255',
            'message' => 'required|max:5000',
        ]);

        $contact = new Contact();
        $contact->user_id = auth()->id();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();

        return back()->with('success', 'Сообщение отправлено, мы ответим на вашу почту.');
    }
}
