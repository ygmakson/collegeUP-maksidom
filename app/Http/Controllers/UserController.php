<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Регистрация, вход, личный кабинет и личные данные
class UserController extends Controller
{
    public function registerForm()
    {
        if (auth()->check()) {
            return redirect()->route('cabinet');
        }
        $categories = Category::where('is_active', true)->get();
        return view('auth.register', compact('categories'));
    }

    public function register(Request $request)
    {
        if (auth()->check()) {
            return redirect()->route('cabinet');
        }
        $request->validate([
            'fio' => ['required', 'max:255', 'regex:/^[\p{Cyrillic}\s\-]+$/u'],
            'login' => ['required', 'max:50', 'regex:/^[A-Za-z0-9\-]+$/', 'unique:users,login'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'max:20'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'password_repeat' => ['required', 'same:password'],
            'role' => ['required', 'in:customer,executor'],
            'rules' => ['accepted'],
            'organization' => ['nullable', 'max:255'],
            'city' => ['required_if:role,executor', 'nullable', 'max:100'],
            'category_id' => ['required_if:role,executor', 'nullable', 'exists:categories,id'],
        ], [
            'fio.regex' => 'ФИО: только кириллица, пробел и тире.',
            'login.regex' => 'Логин: только латиница, цифры и тире.',
            'phone.regex' => 'Телефон: только цифры.',
            'password.min' => 'Пароль не короче 6 символов.',
            'password_repeat.same' => 'Пароли не совпадают.',
            'rules.accepted' => 'Нужно согласиться с правилами.',
            'city.required_if' => 'Укажите город.',
            'category_id.required_if' => 'Выберите основную категорию услуг.',
        ]);

        $user = new User();
        $user->fio = $request->fio;
        $user->login = $request->login;
        $user->phone = $request->phone;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        if ($request->role == 'executor') {
            $user->organization = $request->organization;
            $user->city = $request->city;
            $user->category_id = $request->category_id;
        }
        $user->save();

        Auth::login($user);
        return redirect()->route('cabinet')->with('success', 'Вы зарегистрированы!');
    }

    public function loginForm()
    {
        if (auth()->check()) {
            return redirect()->route('cabinet');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('login', $request->login)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withInput($request->only('login'))->withErrors(['login' => 'Неверный логин или пароль.']);
        }

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('cabinet');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // «Личный кабинет» — отправляем на нужную страницу по роли
    public function cabinet()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        if (auth()->user()->role == 'admin') {
            return redirect()->route('admin.users');
        }
        if (auth()->user()->role == 'executor') {
            return redirect()->route('executor.profile');
        }
        return redirect()->route('orders.index');
    }

    public function profile()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $user = auth()->user();
        $contacts = Contact::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('email', $user->email);
        })->latest()->paginate(5);

        return view('user.profile', compact('contacts'));
    }

    public function profileUpdate(Request $request)
    {
        if (!auth()->check() || auth()->user()->is_blocked) {
            abort(403);
        }
        $user = auth()->user();
        $request->validate([
            'fio' => ['required', 'max:255', 'regex:/^[\p{Cyrillic}\s\-]+$/u'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'max:20'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'min:6'],
            'password_repeat' => ['nullable', 'same:password'],
        ]);

        $user->fio = $request->fio;
        $user->phone = $request->phone;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return back()->with('success', 'Данные сохранены.');
    }
}
