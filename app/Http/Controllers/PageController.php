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
        $services = Service::where('is_active', true);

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
        $categories = Category::where('is_active', true)->get();
        $subcategories = Subcategory::where('is_active', true)->get();

        return view('pages.services', compact('services', 'categories', 'subcategories'));
    }

    // страница вида услуги + исполнители, которые её предлагают
    public function service($id)
    {
        $service = Service::findOrFail($id);
        if (!$service->is_active) {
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
            $executors->where('category_id', $request->category_id);
        }
        if ($request->filled('city')) {
            $executors->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('rating')) {
            $executors->whereRaw('(select avg(rating) from reviews where reviews.executor_id = users.id and reviews.is_hidden = 0) >= ?', [$request->rating]);
        }
        if ($request->filled('max_price')) {
            $executors->whereHas('executorServices', function ($q) use ($request) {
                $q->where('price', '<=', $request->max_price);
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
        return view('pages.how');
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
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->subject = $request->subject;
        $contact->message = $request->message;
        $contact->save();

        return back()->with('success', 'Сообщение отправлено, мы ответим на вашу почту.');
    }
}
