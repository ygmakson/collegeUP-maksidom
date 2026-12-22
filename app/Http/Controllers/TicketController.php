<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

// Обращения пользователя в поддержку (заблокированному пользователю разрешены)
class TicketController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $tickets = Ticket::where('user_id', auth()->id())->latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    // заказы пользователя для выпадающего списка
    private function myOrders()
    {
        $field = auth()->user()->role == 'executor' ? 'executor_id' : 'customer_id';
        return Order::where($field, auth()->id())->latest()->get();
    }

    public function create(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $orders = $this->myOrders();
        $order_id = $request->order_id;
        return view('tickets.create', compact('orders', 'order_id'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role == 'admin') {
            abort(403);
        }
        $request->validate([
            'subject' => 'required|max:255',
            'description' => 'required|max:5000',
            'order_id' => 'nullable|exists:orders,id',
        ]);
        if ($request->order_id && !$this->myOrders()->contains('id', (int) $request->order_id)) {
            abort(403);
        }

        $ticket = new Ticket();
        $ticket->user_id = auth()->id();
        $ticket->order_id = $request->order_id;
        $ticket->subject = $request->subject;
        $ticket->description = $request->description;
        $ticket->status = 'Новое';
        $ticket->save();

        NoticeController::sendAdmins('Новое обращение: ' . $ticket->subject, route('admin.tickets.show', $ticket->id));
        return redirect()->route('tickets.show', $ticket->id)->with('success', 'Обращение создано.');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $ticket = Ticket::findOrFail($id);
        if ($ticket->user_id != auth()->id()) {
            abort(403);
        }
        return view('tickets.show', compact('ticket'));
    }

    public function reply(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role == 'admin') {
            abort(403);
        }
        $ticket = Ticket::findOrFail($id);
        if ($ticket->user_id != auth()->id()) {
            abort(403);
        }
        if ($ticket->status == 'Закрыто') {
            return back()->withErrors(['body' => 'Обращение закрыто.']);
        }
        $request->validate(['body' => 'required|max:5000']);

        $message = new TicketMessage();
        $message->ticket_id = $ticket->id;
        $message->user_id = auth()->id();
        $message->is_admin = false;
        $message->body = $request->body;
        $message->save();

        $ticket->status = 'В обработке';
        $ticket->save();

        NoticeController::sendAdmins('Новый ответ по обращению: ' . $ticket->subject, route('admin.tickets.show', $ticket->id));
        return back()->with('success', 'Сообщение отправлено.');
    }
}
