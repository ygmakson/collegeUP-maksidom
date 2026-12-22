<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\User;

// Уведомления внутри системы
class NoticeController extends Controller
{
    // отправить уведомление: NoticeController::send($userId, 'Текст', route(...))
    public static function send($userId, $text, $url = null)
    {
        $notice = new Notice();
        $notice->user_id = $userId;
        $notice->text = $text;
        $notice->url = $url;
        $notice->save();
    }

    // уведомление всем администраторам
    public static function sendAdmins($text, $url = null)
    {
        foreach (User::where('role', 'admin')->get() as $admin) {
            self::send($admin->id, $text, $url);
        }
    }

    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $notices = Notice::where('user_id', auth()->id())->latest()->paginate(20);
        return view('user.notices', compact('notices'));
    }

    public function read($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $notice = Notice::findOrFail($id);
        if ($notice->user_id != auth()->id()) {
            abort(403);
        }
        $notice->read_at = now();
        $notice->save();
        return redirect($notice->url ?: route('notices.index'));
    }

    public function readAll()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        Notice::where('user_id', auth()->id())->whereNull('read_at')->update(['read_at' => now()]);
        return back()->with('success', 'Все уведомления прочитаны.');
    }
}
