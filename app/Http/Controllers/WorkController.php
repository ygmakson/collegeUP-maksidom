<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ExecutorService;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Review;
use App\Models\Service;
use App\Models\Stage;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Исполнитель: доступные заявки, отклики, свои заказы, этапы, отзывы
class WorkController extends Controller
{
    // подходит ли заявка под услуги исполнителя (по подкатегории)
    private function fits($order)
    {
        $serviceIds = Service::where('subcategory_id', $order->subcategory_id)->pluck('id');
        return ExecutorService::where('user_id', auth()->id())->whereIn('service_id', $serviceIds)->exists();
    }

    // ---------- доступные заявки ----------
    public function available(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $serviceIds = ExecutorService::where('user_id', auth()->id())->pluck('service_id');
        $subcategoryIds = Service::whereIn('id', $serviceIds)->pluck('subcategory_id')->unique();
        $orders = Order::where('status', 'Открыта')->where('is_blocked', false)->whereIn('subcategory_id', $subcategoryIds);
        if ($request->filled('category_id')) {
            $orders->where('category_id', $request->category_id);
        }
        if ($request->filled('subcategory_id')) {
            $orders->where('subcategory_id', $request->subcategory_id);
        }
        if ($request->filled('city')) {
            $orders->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('budget_from')) {
            $orders->where('budget_max', '>=', $request->budget_from);
        }
        if ($request->filled('budget_to')) {
            $orders->where('budget_min', '<=', $request->budget_to);
        }
        if ($request->filled('date_from')) {
            $orders->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $orders->whereDate('created_at', '<=', $request->date_to);
        }
        $orders = $orders->latest()->paginate(10)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $subcategories = Subcategory::where('is_active', true)->get();
        return view('executor.available', compact('orders', 'categories', 'subcategories'));
    }

    public function availableShow($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $user = auth()->user();
        $order = Order::findOrFail($id);
        $myOffers = Offer::where('order_id', $order->id)->where('user_id', $user->id)->get();
        $isOpen = $order->status == 'Открыта' && !$order->is_blocked;
        if ($isOpen && !$this->fits($order) && $myOffers->isEmpty() && $order->executor_id != $user->id) {
            abort(404);
        }
        if (!$isOpen && $myOffers->isEmpty() && $order->executor_id != $user->id) {
            abort(404);
        }

        $active = $myOffers->where('status', 'Ожидает рассмотрения')->first();
        $message = null;
        $canOffer = false;
        if ($isOpen && !$active) {
            if ($user->moderation != 'Одобрен' || $user->is_blocked) {
                $message = 'Отправлять предложения можно только после одобрения профиля модератором.';
            } elseif (!$this->fits($order)) {
                $message = 'Заявка не подходит под ваши услуги — добавьте подходящую услугу.';
            } else {
                $canOffer = true;
            }
        }
        return view('executor.available-show', compact('order', 'active', 'canOffer', 'message'));
    }

    // ---------- отклики ----------
    public function offers()
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $offers = Offer::where('user_id', auth()->id())->latest()->paginate(10);
        return view('executor.offers', compact('offers'));
    }

    public function offerStore(Request $request, $orderId)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'price' => 'required|numeric|min:1',
            'days' => 'required|integer|min:1|max:3650',
            'description' => 'required|max:3000',
            'comment' => 'nullable|max:2000',
        ]);
        $user = auth()->user();

        // блокируем заявку на время проверки — защита от дублей отклика
        $error = DB::transaction(function () use ($user, $orderId, $request) {
            $order = Order::where('id', $orderId)->lockForUpdate()->firstOrFail();
            if ($order->status != 'Открыта' || $order->is_blocked) {
                return 'Заявка недоступна для откликов.';
            }
            if ($user->moderation != 'Одобрен') {
                return 'Ваш профиль не одобрен модератором.';
            }
            if (!$this->fits($order)) {
                return 'Заявка не подходит под ваши услуги.';
            }
            if (Offer::where('order_id', $order->id)->where('user_id', $user->id)->where('status', 'Ожидает рассмотрения')->exists()) {
                return 'Вы уже отправили предложение по этой заявке.';
            }

            $offer = new Offer();
            $offer->order_id = $order->id;
            $offer->user_id = $user->id;
            $offer->price = $request->price;
            $offer->days = $request->days;
            $offer->description = $request->description;
            $offer->comment = $request->comment;
            $offer->status = 'Ожидает рассмотрения';
            $offer->save();

            NoticeController::send($order->customer_id, 'Новое предложение по заявке «' . $order->title . '».', route('orders.show', $order->id));
            return null;
        });

        if ($error) {
            return back()->withInput()->withErrors(['offer' => $error]);
        }
        return back()->with('success', 'Предложение отправлено.');
    }

    // изменить/отозвать можно, пока заказчик не принял
    private function myOffer($id)
    {
        $offer = Offer::findOrFail($id);
        if ($offer->user_id != auth()->id()) {
            abort(403);
        }
        if ($offer->status != 'Ожидает рассмотрения' || !in_array($offer->order->status, ['Открыта', 'Выбор исполнителя'])) {
            abort(403);
        }
        return $offer;
    }

    public function offerEdit($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $offer = $this->myOffer($id);
        return view('executor.offer-edit', compact('offer'));
    }

    public function offerUpdate(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $offer = $this->myOffer($id);
        $request->validate([
            'price' => 'required|numeric|min:1',
            'days' => 'required|integer|min:1|max:3650',
            'description' => 'required|max:3000',
            'comment' => 'nullable|max:2000',
        ]);
        $offer->price = $request->price;
        $offer->days = $request->days;
        $offer->description = $request->description;
        $offer->comment = $request->comment;
        $offer->save();

        NoticeController::send($offer->order->customer_id, 'Исполнитель изменил предложение по заявке «' . $offer->order->title . '».', route('orders.show', $offer->order_id));
        return redirect()->route('work.available.show', $offer->order_id)->with('success', 'Предложение обновлено.');
    }

    public function offerWithdraw($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $offer = $this->myOffer($id);
        $offer->status = 'Отозвано';
        $offer->save();
        return back()->with('success', 'Предложение отозвано.');
    }

    // ---------- мои заказы ----------
    public function orders(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $orders = Order::where('executor_id', auth()->id());
        if ($request->filled('status')) {
            $orders->where('status', $request->status);
        }
        $orders = $orders->latest()->paginate(10)->withQueryString();
        $statuses = OrderController::STATUSES;
        return view('executor.orders', compact('orders', 'statuses'));
    }

    public function show($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->executor_id != auth()->id()) {
            abort(403);
        }
        $sum = $order->stages->sum('price');
        return view('executor.order', compact('order', 'sum'));
    }

    // ---------- этапы ----------
    public function stageStore(Request $request, $orderId)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($orderId);
        if ($order->executor_id != auth()->id() || $order->status != 'В работе') {
            abort(403);
        }
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|max:2000',
            'planned_date' => 'required|date',
            'price' => 'required|numeric|min:0',
        ]);
        if ($order->stages->sum('price') + $request->price > $order->price) {
            return back()->withInput()->withErrors(['price' => 'Сумма этапов больше стоимости принятого предложения (' . $order->price . ' ₽).']);
        }

        $stage = new Stage();
        $stage->order_id = $order->id;
        $stage->title = $request->title;
        $stage->description = $request->description;
        $stage->planned_date = $request->planned_date;
        $stage->price = $request->price;
        $stage->status = 'Запланирован';
        $stage->save();

        NoticeController::send($order->customer_id, 'Создан этап «' . $stage->title . '» по заказу «' . $order->title . '».', route('orders.show', $order->id));
        return back()->with('success', 'Этап добавлен.');
    }

    // этап можно менять, пока он не отправлен на проверку
    private function myStage($order, $stage)
    {
        if ($order->executor_id != auth()->id() || $order->status != 'В работе' || $stage->order_id != $order->id) {
            abort(403);
        }
        if (!in_array($stage->status, ['Запланирован', 'В работе', 'На доработке'])) {
            abort(403);
        }
    }

    public function stageUpdate(Request $request, $orderId, $stageId)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($orderId);
        $stage = Stage::findOrFail($stageId);
        $this->myStage($order, $stage);
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|max:2000',
            'planned_date' => 'required|date',
            'price' => 'required|numeric|min:0',
        ]);
        $others = Stage::where('order_id', $order->id)->where('id', '!=', $stage->id)->sum('price');
        if ($others + $request->price > $order->price) {
            return back()->withErrors(['price' => 'Сумма этапов больше стоимости принятого предложения.']);
        }

        $dateChanged = date('Y-m-d', strtotime($stage->planned_date)) != $request->planned_date;
        $stage->title = $request->title;
        $stage->description = $request->description;
        $stage->planned_date = $request->planned_date;
        $stage->price = $request->price;
        $stage->save();

        if ($dateChanged) {
            NoticeController::send($order->customer_id, 'Изменены сроки этапа «' . $stage->title . '».', route('orders.show', $order->id));
        }
        return back()->with('success', 'Этап обновлён.');
    }

    public function stageStart($orderId, $stageId)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($orderId);
        $stage = Stage::findOrFail($stageId);
        $this->myStage($order, $stage);
        $stage->status = 'В работе';
        $stage->save();
        return back()->with('success', 'Этап в работе.');
    }

    public function stageSend(Request $request, $orderId, $stageId)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($orderId);
        $stage = Stage::findOrFail($stageId);
        $this->myStage($order, $stage);
        $request->validate([
            'photos' => 'nullable|array|max:10',
            'photos.*' => self::IMG,
        ]);

        $photos = json_decode($stage->photos ?? '[]', true);
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photos[] = $file->store('stages', 'public');
            }
        }
        $stage->photos = json_encode($photos);
        $stage->status = 'На проверке';
        $stage->save();

        NoticeController::send($order->customer_id, 'Этап «' . $stage->title . '» отправлен на проверку.', route('orders.show', $order->id));
        return back()->with('success', 'Этап отправлен на проверку.');
    }

    // весь заказ на итоговую проверку
    public function orderSend($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->executor_id != auth()->id() || $order->status != 'В работе') {
            abort(403);
        }
        $stages = $order->stages;
        if ($stages->isEmpty()) {
            return back()->withErrors(['order' => 'Создайте хотя бы один этап.']);
        }
        if ($stages->where('status', '!=', 'Выполнен')->count() > 0) {
            return back()->withErrors(['order' => 'Все этапы должны быть выполнены (подтверждены заказчиком).']);
        }
        if (abs($stages->sum('price') - $order->price) > 0.01) {
            return back()->withErrors(['order' => 'Сумма этапов (' . $stages->sum('price') . ' ₽) должна равняться стоимости заказа (' . $order->price . ' ₽).']);
        }
        OrderController::setStatus($order, 'На проверке', 'Исполнитель отправил заказ на проверку');
        NoticeController::send($order->customer_id, 'Заказ «' . $order->title . '» отправлен на итоговую проверку.', route('orders.show', $order->id));
        return back()->with('success', 'Заказ отправлен на проверку.');
    }

    public function reviews()
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $avg = Review::where('executor_id', auth()->id())->where('is_hidden', false)->avg('rating');
        $reviews = Review::where('executor_id', auth()->id())->where('is_hidden', false)->latest()->paginate(10);
        return view('executor.reviews', compact('reviews', 'avg'));
    }
}
