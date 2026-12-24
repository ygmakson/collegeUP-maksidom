<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\Review;
use App\Models\Stage;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// Заказчик: заявки, предложения, этапы, завершение, отзыв
class OrderController extends Controller
{
    const STATUSES = ['Открыта', 'Выбор исполнителя', 'В работе', 'На проверке', 'Завершена', 'Отменена'];

    // смена статуса заказа с записью в историю: OrderController::setStatus($order, 'В работе', 'Комментарий')
    public static function setStatus($order, $newStatus, $comment = null)
    {
        $history = new OrderHistory();
        $history->order_id = $order->id;
        $history->user_id = auth()->id();
        $history->old_status = $order->status;
        $history->new_status = $newStatus;
        $history->comment = $comment;
        $history->save();

        $order->status = $newStatus;
        $order->save();
    }

    public function index(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'customer') {
            abort(403);
        }
        $orders = Order::where('customer_id', auth()->id());
        if ($request->filled('status')) {
            $orders->where('status', $request->status);
        }
        $orders = $orders->latest()->paginate(10)->withQueryString();
        $statuses = self::STATUSES;
        return view('customer.orders', compact('orders', 'statuses'));
    }

    public function create()
    {
        if (!auth()->check() || auth()->user()->role != 'customer') {
            abort(403);
        }
        $categories = Category::where('is_active', true)->get();
        $subcategories = Subcategory::where('is_active', true)->get();
        $order = null;
        $formValues = fn ($f) => old($f, '');
        return view('customer.order-form', compact('categories', 'subcategories', 'order', 'formValues'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:categories,id,is_active,1',
            'subcategory_id' => 'required|exists:subcategories,id,is_active,1',
            'description' => 'required|min:10|max:5000',
            'city' => 'required|max:100',
            'address' => 'required|max:255',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget_min' => 'required|numeric|min:0',
            'budget_max' => 'required|numeric|gte:budget_min',
            'photos' => 'nullable|array|max:10',
            'photos.*' => self::IMG,
        ], [
            'end_date.after_or_equal' => 'Дата завершения не может быть раньше даты начала.',
            'start_date.after_or_equal' => 'Дата начала не может быть в прошлом.',
            'budget_max.gte' => 'Минимальный бюджет не может быть больше максимального.',
            'photos.*.mimes' => 'Фото: только JPG, JPEG, PNG, WEBP.',
            'photos.*.max' => 'Фото: не более 5 МБ.',
        ]);

        // подкатегория должна относиться к выбранной категории
        if (!Subcategory::where('id', $request->subcategory_id)->where('category_id', $request->category_id)->exists()) {
            return back()->withInput()->withErrors(['subcategory_id' => 'Подкатегория не относится к категории.']);
        }

        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photos[] = $file->store('orders', 'public');
            }
        }

        $order = new Order();
        $order->customer_id = auth()->id();
        $order->title = $request->title;
        $order->category_id = $request->category_id;
        $order->subcategory_id = $request->subcategory_id;
        $order->description = $request->description;
        $order->city = $request->city;
        $order->address = $request->address;
        $order->start_date = $request->start_date;
        $order->end_date = $request->end_date;
        $order->budget_min = $request->budget_min;
        $order->budget_max = $request->budget_max;
        $order->photos = json_encode($photos);
        $order->status = 'Открыта';
        $order->save();

        $history = new OrderHistory();
        $history->order_id = $order->id;
        $history->user_id = auth()->id();
        $history->new_status = 'Открыта';
        $history->comment = 'Заявка создана';
        $history->save();

        return redirect()->route('orders.show', $order->id)->with('success', 'Заявка создана.');
    }

    public function show($id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer') {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id()) {
            abort(403);
        }
        $offers = Offer::where('order_id', $order->id)->where('status', '!=', 'Отозвано')->latest()->get();
        return view('customer.order', compact('order', 'offers'));
    }

    // редактировать можно, пока не принято предложение
    public function edit($id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer') {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id() || !in_array($order->status, ['Открыта', 'Выбор исполнителя'])) {
            abort(403);
        }
        $categories = Category::where('is_active', true)->get();
        $subcategories = Subcategory::where('is_active', true)->get();
        $formValues = fn ($f) => old($f, $order ? (in_array($f, ['start_date', 'end_date']) ? date('Y-m-d', strtotime($order->$f)) : $order->$f) : '');
        return view('customer.order-form', compact('categories', 'subcategories', 'order', 'formValues'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id() || !in_array($order->status, ['Открыта', 'Выбор исполнителя'])) {
            abort(403);
        }
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:categories,id,is_active,1',
            'subcategory_id' => 'required|exists:subcategories,id,is_active,1',
            'description' => 'required|min:10|max:5000',
            'city' => 'required|max:100',
            'address' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'budget_min' => 'required|numeric|min:0',
            'budget_max' => 'required|numeric|gte:budget_min',
            'photos' => 'nullable|array|max:10',
            'photos.*' => self::IMG,
        ], [
            'end_date.after_or_equal' => 'Дата завершения не может быть раньше даты начала.',
            'budget_max.gte' => 'Минимальный бюджет не может быть больше максимального.',
            'photos.*.mimes' => 'Фото: только JPG, JPEG, PNG, WEBP.',
            'photos.*.max' => 'Фото: не более 5 МБ.',
        ]);
        if (!Subcategory::where('id', $request->subcategory_id)->where('category_id', $request->category_id)->exists()) {
            return back()->withInput()->withErrors(['subcategory_id' => 'Подкатегория не относится к категории.']);
        }

        $photos = json_decode($order->photos ?? '[]', true) ?: [];
        $request->validate([
            'remove' => 'nullable|array',
            'remove.*' => 'string',
        ]);
        if ($request->remove) {
            foreach ($request->remove as $path) {
                if (in_array($path, $photos, true)) {
                    $photos = array_values(array_diff($photos, [$path]));
                    Storage::disk('public')->delete($path);
                }
            }
        }
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photos[] = $file->store('orders', 'public');
            }
        }

        $order->title = $request->title;
        $order->category_id = $request->category_id;
        $order->subcategory_id = $request->subcategory_id;
        $order->description = $request->description;
        $order->city = $request->city;
        $order->address = $request->address;
        $order->start_date = $request->start_date;
        $order->end_date = $request->end_date;
        $order->budget_min = $request->budget_min;
        $order->budget_max = $request->budget_max;
        $order->photos = json_encode($photos);
        $order->save();

        return redirect()->route('orders.show', $order->id)->with('success', 'Заявка обновлена.');
    }

    // перейти к выбору исполнителя
    public function selecting($id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id() || $order->status != 'Открыта') {
            abort(403);
        }
        if (!Offer::where('order_id', $order->id)->where('status', 'Ожидает рассмотрения')->exists()) {
            return back()->withErrors(['offer' => 'Сначала дождитесь хотя бы одного предложения.']);
        }
        self::setStatus($order, 'Выбор исполнителя');
        return back()->with('success', 'Заявка переведена в статус «Выбор исполнителя».');
    }

    // отмена — только до принятия предложения
    public function cancel($id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id() || !in_array($order->status, ['Открыта', 'Выбор исполнителя'])) {
            abort(403, 'Заказ в работе отменяется через обращение.');
        }
        $waiting = Offer::where('order_id', $order->id)->where('status', 'Ожидает рассмотрения')->get();
        foreach ($waiting as $offer) {
            $offer->status = 'Отклонено';
            $offer->save();
            NoticeController::send($offer->user_id, 'Заявка «' . $order->title . '» отменена заказчиком.');
        }
        self::setStatus($order, 'Отменена', 'Отменена заказчиком');
        return redirect()->route('orders.index')->with('success', 'Заявка отменена.');
    }

    // принять предложение. lockForUpdate не даёт принять два предложения одновременно
    public function accept($orderId, $offerId)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($orderId);
        $offer = Offer::findOrFail($offerId);
        if ($order->customer_id != auth()->id() || $offer->order_id != $order->id) {
            abort(403);
        }

        $ok = DB::transaction(function () use ($order, $offer) {
            $order = Order::where('id', $order->id)->lockForUpdate()->first();
            $offer = Offer::where('id', $offer->id)->lockForUpdate()->first();
            if (!in_array($order->status, ['Открыта', 'Выбор исполнителя']) || $order->is_blocked || $offer->status != 'Ожидает рассмотрения') {
                return false;
            }
            if (!User::where('id', $offer->user_id)->where('role', 'executor')->where('moderation', 'Одобрен')->where('is_blocked', false)->exists()) {
                return false;
            }
            // остальные предложения отклоняем
            $others = Offer::where('order_id', $order->id)->where('id', '!=', $offer->id)->where('status', 'Ожидает рассмотрения')->get();
            foreach ($others as $other) {
                $other->status = 'Отклонено';
                $other->save();
                NoticeController::send($other->user_id, 'Ваше предложение по заявке «' . $order->title . '» отклонено.');
            }

            $offer->status = 'Принято';
            $offer->save();

            $order->executor_id = $offer->user_id;
            $order->price = $offer->price;
            self::setStatus($order, 'В работе', 'Принято предложение исполнителя');
            NoticeController::send($offer->user_id, 'Ваше предложение по заявке «' . $order->title . '» принято!', route('work.show', $order->id));
            return true;
        });

        if (!$ok) {
            return back()->withErrors(['offer' => 'Это предложение уже нельзя принять.']);
        }
        return back()->with('success', 'Исполнитель выбран, заказ в работе.');
    }

    // ---------- этапы ----------
    public function stageOk($orderId, $stageId)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($orderId);
        $stage = Stage::findOrFail($stageId);
        if ($order->customer_id != auth()->id() || $stage->order_id != $order->id || $stage->status != 'На проверке') {
            abort(403);
        }
        $stage->status = 'Выполнен';
        $stage->real_date = now();
        $stage->save();
        NoticeController::send($order->executor_id, 'Этап «' . $stage->title . '» подтверждён.', route('work.show', $order->id));
        return back()->with('success', 'Этап подтверждён.');
    }

    public function stageBack(Request $request, $orderId, $stageId)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($orderId);
        $stage = Stage::findOrFail($stageId);
        if ($order->customer_id != auth()->id() || $stage->order_id != $order->id || $stage->status != 'На проверке') {
            abort(403);
        }
        $request->validate(['reason' => 'required|max:500'], ['reason.required' => 'Укажите причину возврата.']);
        $stage->status = 'На доработке';
        $stage->rework_reason = $request->reason;
        $stage->save();
        NoticeController::send($order->executor_id, 'Этап «' . $stage->title . '» возвращён на доработку: ' . $request->reason, route('work.show', $order->id));
        return back()->with('success', 'Этап возвращён на доработку.');
    }

    // ---------- завершение ----------
    public function done($id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id() || $order->status != 'На проверке') {
            abort(403);
        }
        self::setStatus($order, 'Завершена', 'Заказчик подтвердил завершение');
        NoticeController::send($order->executor_id, 'Заказ «' . $order->title . '» завершён.', route('work.show', $order->id));
        return back()->with('success', 'Заказ завершён. Можно оставить отзыв.');
    }

    public function back(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id() || $order->status != 'На проверке') {
            abort(403);
        }
        $request->validate(['reason' => 'required|max:500'], ['reason.required' => 'Укажите причину.']);
        self::setStatus($order, 'В работе', 'Возврат на доработку: ' . $request->reason);
        NoticeController::send($order->executor_id, 'Заказ «' . $order->title . '» возвращён на доработку: ' . $request->reason, route('work.show', $order->id));
        return back()->with('success', 'Заказ возвращён исполнителю.');
    }

    // ---------- отзыв ----------
    public function review(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'customer' || auth()->user()->is_blocked) {
            abort(403);
        }
        $order = Order::findOrFail($id);
        if ($order->customer_id != auth()->id() || $order->status != 'Завершена') {
            abort(403, 'Отзыв — только после завершения заказа.');
        }
        if (Review::where('order_id', $order->id)->exists()) {
            return back()->withErrors(['rating' => 'Вы уже оставили отзыв.']);
        }
        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|max:2000',
        ]);

        $review = new Review();
        $review->order_id = $order->id;
        $review->customer_id = auth()->id();
        $review->executor_id = $order->executor_id;
        $review->rating = $request->rating;
        $review->comment = $request->comment;
        $review->save();

        NoticeController::send($order->executor_id, 'Вы получили новый отзыв.', route('executor.reviews'));
        return back()->with('success', 'Спасибо за отзыв!');
    }
}
