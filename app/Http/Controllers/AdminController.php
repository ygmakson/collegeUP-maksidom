<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Review;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use Illuminate\Http\Request;

// Администратор: пользователи, модерация, заявки, отзывы, обращения, сообщения
class AdminController extends Controller
{
    const TICKET_STATUSES = ['Новое', 'В обработке', 'Ожидает ответа пользователя', 'Решено', 'Закрыто'];

    // ---------- пользователи ----------
    public function users(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $users = User::where('role', '!=', 'admin');
        if ($request->filled('role')) {
            $users->where('role', $request->role);
        }
        if ($request->status == 'blocked') {
            $users->where('is_blocked', true);
        }
        if ($request->status == 'active') {
            $users->where('is_blocked', false);
        }
        if ($request->filled('q')) {
            $word = '%' . $request->q . '%';
            $users->where(function ($q) use ($word) {
                $q->where('fio', 'like', $word)->orWhere('login', 'like', $word)->orWhere('email', 'like', $word);
            });
        }
        $users = $users->latest()->paginate(15)->withQueryString();
        return view('admin.users', compact('users'));
    }

    public function userShow($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        $mine = function ($q) use ($user) {
            $q->where('customer_id', $user->id)->orWhere('executor_id', $user->id);
        };
        $active = Order::where($mine)->whereNotIn('status', ['Завершена', 'Отменена'])->latest()->get();
        $history = Order::where($mine)->whereIn('status', ['Завершена', 'Отменена'])->latest()->limit(20)->get();
        return view('admin.user', compact('user', 'active', 'history'));
    }

    public function userEdit($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        if ($user->role == 'admin') {
            abort(403);
        }
        return view('admin.user-edit', compact('user'));
    }

    public function userUpdate(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        if ($user->role == 'admin') {
            abort(403);
        }
        $request->validate([
            'fio' => ['required', 'max:255', 'regex:/^[\p{Cyrillic}\s\-]+$/u'],
            'login' => ['required', 'max:50', 'regex:/^[A-Za-z0-9\-]+$/', 'unique:users,login,' . $user->id],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'max:20'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
        ]);
        $user->fio = $request->fio;
        $user->login = $request->login;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->save();
        return redirect()->route('admin.users.show', $user->id)->with('success', 'Данные сохранены.');
    }

    public function userBlock(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        if ($user->role == 'admin') {
            abort(403);
        }
        $request->validate(['reason' => 'required|max:255']);
        $user->is_blocked = true;
        $user->block_reason = $request->reason;
        $user->save();
        NoticeController::send($user->id, 'Ваш аккаунт заблокирован. Причина: ' . $request->reason);
        return back()->with('success', 'Пользователь заблокирован.');
    }

    public function userUnblock($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        $user->is_blocked = false;
        $user->block_reason = null;
        $user->save();
        NoticeController::send($user->id, 'Ваш аккаунт разблокирован.');
        return back()->with('success', 'Пользователь разблокирован.');
    }

    // ---------- модерация исполнителей ----------
    public function executors(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $status = $request->get('status', 'На модерации');
        $executors = User::where('role', 'executor');
        if ($status != 'all') {
            $executors->where('moderation', $status);
        }
        $executors = $executors->latest()->paginate(15)->withQueryString();
        $statuses = ['Черновик', 'На модерации', 'Одобрен', 'Отклонён', 'Заблокирован'];
        return view('admin.executors', compact('executors', 'status', 'statuses'));
    }

    public function executorShow($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $executor = User::findOrFail($id);
        if ($executor->role != 'executor') {
            abort(404);
        }
        $orders = Order::where('executor_id', $executor->id)->latest()->limit(10)->get();
        return view('admin.executor', compact('executor', 'orders'));
    }

    public function executorApprove($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        $user->moderation = 'Одобрен';
        $user->reject_reason = null;
        $user->save();
        NoticeController::send($user->id, 'Ваш профиль одобрен. Можно отправлять предложения!', route('executor.profile'));
        return back()->with('success', 'Профиль одобрен.');
    }

    public function executorReject(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        $request->validate(['reason' => 'required|max:255']);
        $user->moderation = 'Отклонён';
        $user->reject_reason = $request->reason;
        $user->save();
        NoticeController::send($user->id, 'Профиль отклонён: ' . $request->reason . '. Исправьте и отправьте повторно.', route('executor.profile'));
        return back()->with('success', 'Профиль отклонён.');
    }

    public function executorSuspend(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        $request->validate(['reason' => 'required|max:255']);
        $user->moderation = 'Заблокирован';
        $user->reject_reason = $request->reason;
        $user->save();
        NoticeController::send($user->id, 'Ваша деятельность приостановлена: ' . $request->reason, route('executor.profile'));
        return back()->with('success', 'Деятельность приостановлена.');
    }

    public function executorResume($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $user = User::findOrFail($id);
        $user->moderation = 'Одобрен';
        $user->reject_reason = null;
        $user->save();
        NoticeController::send($user->id, 'Ваша деятельность возобновлена.', route('executor.profile'));
        return back()->with('success', 'Деятельность возобновлена.');
    }

    // ---------- заявки ----------
    public function orders(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $orders = Order::query();
        if ($request->filled('category_id')) {
            $orders->where('category_id', $request->category_id);
        }
        if ($request->filled('city')) {
            $orders->where('city', 'like', '%' . $request->city . '%');
        }
        if ($request->filled('status')) {
            $orders->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $orders->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $orders->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('customer')) {
            $word = '%' . $request->customer . '%';
            $orders->whereHas('customer', function ($q) use ($word) {
                $q->where('fio', 'like', $word)->orWhere('login', 'like', $word);
            });
        }
        $orders = $orders->latest()->paginate(15)->withQueryString();
        $categories = Category::all();
        $statuses = OrderController::STATUSES;
        return view('admin.orders', compact('orders', 'categories', 'statuses'));
    }

    public function orderShow($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $order = Order::findOrFail($id);
        return view('admin.order', compact('order'));
    }

    public function orderBlock(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $order = Order::findOrFail($id);
        $request->validate(['reason' => 'required|max:255']);
        $order->is_blocked = true;
        $order->block_reason = $request->reason;
        $order->save();
        NoticeController::send($order->customer_id, 'Заявка «' . $order->title . '» заблокирована: ' . $request->reason, route('orders.show', $order->id));
        return back()->with('success', 'Заявка заблокирована.');
    }

    public function orderUnblock($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $order = Order::findOrFail($id);
        $order->is_blocked = false;
        $order->block_reason = null;
        $order->save();
        NoticeController::send($order->customer_id, 'Заявка «' . $order->title . '» разблокирована.', route('orders.show', $order->id));
        return back()->with('success', 'Заявка разблокирована.');
    }

    // ---------- отзывы ----------
    public function reviews(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $reviews = Review::query();
        if ($request->filled('rating')) {
            $reviews->where('rating', $request->rating);
        }
        if ($request->filled('executor_id')) {
            $reviews->where('executor_id', $request->executor_id);
        }
        if ($request->filled('date_from')) {
            $reviews->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $reviews->whereDate('created_at', '<=', $request->date_to);
        }
        $reviews = $reviews->latest()->paginate(15)->withQueryString();
        $executors = User::where('role', 'executor')->get();
        return view('admin.reviews', compact('reviews', 'executors'));
    }

    public function reviewHide(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $review = Review::findOrFail($id);
        $request->validate(['reason' => 'required|max:255']);
        $review->is_hidden = true;
        $review->hidden_reason = $request->reason;
        $review->save();
        NoticeController::send($review->customer_id, 'Ваш отзыв скрыт модератором: ' . $request->reason);
        return back()->with('success', 'Отзыв скрыт.');
    }

    public function reviewRestore($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $review = Review::findOrFail($id);
        $review->is_hidden = false;
        $review->hidden_reason = null;
        $review->save();
        return back()->with('success', 'Отзыв восстановлен.');
    }

    // ---------- обращения ----------
    public function tickets(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $tickets = Ticket::query();
        if ($request->filled('status')) {
            $tickets->where('status', $request->status);
        }
        $tickets = $tickets->latest()->paginate(15)->withQueryString();
        $statuses = self::TICKET_STATUSES;
        return view('admin.tickets', compact('tickets', 'statuses'));
    }

    public function ticketShow($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $ticket = Ticket::findOrFail($id);
        $statuses = self::TICKET_STATUSES;
        return view('admin.ticket', compact('ticket', 'statuses'));
    }

    public function ticketReply(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $ticket = Ticket::findOrFail($id);
        $request->validate([
            'status' => 'required|in:' . implode(',', self::TICKET_STATUSES),
            'body' => 'nullable|max:5000',
        ]);
        if ($request->body) {
            $message = new TicketMessage();
            $message->ticket_id = $ticket->id;
            $message->user_id = auth()->id();
            $message->is_admin = true;
            $message->body = $request->body;
            $message->save();
            NoticeController::send($ticket->user_id, 'Ответ администратора по обращению «' . $ticket->subject . '».', route('tickets.show', $ticket->id));
        }
        if ($request->status != $ticket->status) {
            $ticket->status = $request->status;
            $ticket->save();
            NoticeController::send($ticket->user_id, 'Статус обращения «' . $ticket->subject . '»: ' . $request->status, route('tickets.show', $ticket->id));
        }
        return back()->with('success', 'Сохранено.');
    }

    // ---------- сообщения из «Контактов» ----------
    public function contacts()
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $contacts = Contact::latest()->paginate(15);
        return view('admin.contacts', compact('contacts'));
    }

    public function contactRead($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $contact = Contact::findOrFail($id);
        $contact->is_read = !$contact->is_read;
        $contact->save();
        return back();
    }
}
