<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ExecutorService;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Исполнитель: профиль, модерация, портфолио, свои услуги
class ExecutorController extends Controller
{
    const UNITS = ['час', 'день', 'кв. метр', 'погонный метр', 'штука', 'услуга'];

    public function profile()
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $user = auth()->user();
        $categories = Category::where('is_active', true)->get();
        return view('executor.profile', compact('user', 'categories'));
    }

    public function profileUpdate(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'fio' => ['required', 'max:255', 'regex:/^[\p{Cyrillic}\s\-]+$/u'],
            'phone' => ['required', 'regex:/^[0-9]+$/', 'max:20'],
            'organization' => 'nullable|max:255',
            'city' => 'required|max:100',
            'category_id' => 'required|exists:categories,id,is_active,1',
            'description' => 'required|max:3000',
            'contacts' => 'required|max:1000',
            'photo' => 'nullable|' . self::IMG,
        ]);

        $user = auth()->user();
        $user->fio = $request->fio;
        $user->phone = $request->phone;
        $user->organization = $request->organization;
        $user->city = $request->city;
        $user->category_id = $request->category_id;
        $user->description = $request->description;
        $user->contacts = $request->contacts;
        if ($request->hasFile('photo')) {
            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('profiles', 'public');
        }
        $user->save();
        return back()->with('success', 'Профиль сохранён.');
    }

    // отправить профиль на модерацию (первый раз или после отклонения)
    public function submit()
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $user = auth()->user();
        if (!in_array($user->moderation, ['Черновик', 'Отклонён'])) {
            abort(403);
        }
        if (!$user->description || !$user->contacts) {
            return back()->withErrors(['profile' => 'Заполните описание и контакты и сохраните профиль.']);
        }
        $user->moderation = 'На модерации';
        $user->reject_reason = null;
        $user->save();
        NoticeController::sendAdmins('Исполнитель ' . $user->fio . ' отправил профиль на модерацию.', route('admin.executors.show', $user->id));
        return back()->with('success', 'Профиль отправлен на модерацию.');
    }

    // ---------- портфолио ----------
    public function portfolioAdd(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'title' => 'nullable|max:255',
            'image' => 'required|' . self::IMG,
        ]);
        $item = new Portfolio();
        $item->user_id = auth()->id();
        $item->title = $request->title;
        $item->image = $request->file('image')->store('portfolio', 'public');
        $item->save();
        return back()->with('success', 'Фото добавлено.');
    }

    public function portfolioDelete($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $item = Portfolio::findOrFail($id);
        if ($item->user_id != auth()->id()) {
            abort(403);
        }
        Storage::disk('public')->delete($item->image);
        $item->delete();
        return back()->with('success', 'Фото удалено.');
    }

    // ---------- услуги ----------
    public function services()
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $services = ExecutorService::where('user_id', auth()->id())->latest()->paginate(10);
        return view('executor.services', compact('services'));
    }

    public function serviceCreate()
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $item = null;
        $list = Service::where('is_active', true)->whereHas('subcategory', function ($q) {
            $q->where('is_active', true)->whereHas('category', function ($category) {
                $category->where('is_active', true);
            });
        })->orderBy('name')->get();
        $units = self::UNITS;
        return view('executor.service-form', compact('item', 'list', 'units'));
    }

    public function serviceStore(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'service_id' => 'required|exists:services,id,is_active,1',
            'description' => 'required|max:3000',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|max:50',
            'photo' => 'nullable|' . self::IMG,
        ]);
        $service = Service::with('subcategory.category')->findOrFail($request->service_id);
        if (!$service->subcategory->is_active || !$service->subcategory->category->is_active) {
            return back()->withInput()->withErrors(['service_id' => 'Этот вид услуги сейчас недоступен.']);
        }
        if (ExecutorService::where('user_id', auth()->id())->where('service_id', $request->service_id)->exists()) {
            return back()->withInput()->withErrors(['service_id' => 'Эта услуга у вас уже добавлена.']);
        }

        $item = new ExecutorService();
        $item->user_id = auth()->id();
        $item->service_id = $request->service_id;
        $item->description = $request->description;
        $item->price = $request->price;
        $item->unit = $request->unit;
        if ($request->hasFile('photo')) {
            $item->photo = $request->file('photo')->store('services', 'public');
        }
        $item->save();
        return redirect()->route('executor.services')->with('success', 'Услуга добавлена.');
    }

    public function serviceEdit($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor') {
            abort(403);
        }
        $item = ExecutorService::findOrFail($id);
        if ($item->user_id != auth()->id()) {
            abort(403);
        }
        $list = Service::where('is_active', true)->whereHas('subcategory', function ($q) {
            $q->where('is_active', true)->whereHas('category', function ($category) {
                $category->where('is_active', true);
            });
        })->orderBy('name')->get();
        $units = self::UNITS;
        return view('executor.service-form', compact('item', 'list', 'units'));
    }

    public function serviceUpdate(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $item = ExecutorService::findOrFail($id);
        if ($item->user_id != auth()->id()) {
            abort(403);
        }
        $request->validate([
            'description' => 'required|max:3000',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|max:50',
            'photo' => 'nullable|' . self::IMG,
        ]);
        $item->description = $request->description;
        $item->price = $request->price;
        $item->unit = $request->unit;
        if ($request->hasFile('photo')) {
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            $item->photo = $request->file('photo')->store('services', 'public');
        }
        $item->save();
        return redirect()->route('executor.services')->with('success', 'Услуга обновлена.');
    }

    public function serviceDelete($id)
    {
        if (!auth()->check() || auth()->user()->role != 'executor' || auth()->user()->is_blocked) {
            abort(403);
        }
        $item = ExecutorService::findOrFail($id);
        if ($item->user_id != auth()->id()) {
            abort(403);
        }
        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }
        $item->delete();
        return back()->with('success', 'Услуга удалена.');
    }
}
