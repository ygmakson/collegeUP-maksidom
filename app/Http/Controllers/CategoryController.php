<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ExecutorService;
use App\Models\Order;
use App\Models\Service;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Администратор: категории, подкатегории и справочник видов услуг
class CategoryController extends Controller
{
    // ---------- категории ----------
    public function index()
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $categories = Category::orderBy('name')->paginate(15);
        return view('admin.categories', compact('categories'));
    }

    public function create()
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $category = null;
        return view('admin.category-form', compact('category'));
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:2000',
            'image' => 'nullable|' . self::IMG,
        ]);
        $category = new Category();
        $category->name = $request->name;
        $category->description = $request->description;
        $category->is_active = $request->has('is_active');
        if ($request->hasFile('image')) {
            $category->image = $request->file('image')->store('categories', 'public');
        }
        $category->save();
        return redirect()->route('admin.categories.show', $category->id)->with('success', 'Категория создана.');
    }

    public function show($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $category = Category::findOrFail($id);
        return view('admin.category', compact('category'));
    }

    public function edit($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $category = Category::findOrFail($id);
        return view('admin.category-form', compact('category'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $category = Category::findOrFail($id);
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:2000',
            'image' => 'nullable|' . self::IMG,
        ]);
        $category->name = $request->name;
        $category->description = $request->description;
        $category->is_active = $request->has('is_active');
        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $category->image = $request->file('image')->store('categories', 'public');
        }
        $category->save();
        return redirect()->route('admin.categories.show', $category->id)->with('success', 'Категория обновлена.');
    }

    // если есть связанные заявки/услуги — вместо удаления деактивируем
    public function destroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $category = Category::findOrFail($id);
        $hasOrders = Order::where('category_id', $category->id)->exists();
        $hasExecutors = User::where('category_id', $category->id)->exists();
        $hasServices = ExecutorService::whereHas('service.subcategory', function ($q) use ($category) {
            $q->where('category_id', $category->id);
        })->exists();
        if ($hasOrders || $hasServices || $hasExecutors) {
            $category->is_active = false;
            $category->save();
            return redirect()->route('admin.categories')->with('success', 'Есть связанные заявки или услуги — категория деактивирована.');
        }
        foreach ($category->subcategories as $sub) {
            Service::where('subcategory_id', $sub->id)->delete();
            $sub->delete();
        }
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Категория удалена.');
    }

    // ---------- подкатегории ----------
    public function subStore(Request $request, $categoryId)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $category = Category::findOrFail($categoryId);
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:2000',
        ]);
        if (!$category->is_active) {
            return back()->withInput()->withErrors(['name' => 'Нельзя добавлять подкатегорию в неактивную категорию.']);
        }
        $sub = new Subcategory();
        $sub->category_id = $category->id;
        $sub->name = $request->name;
        $sub->description = $request->description;
        $sub->save();
        return back()->with('success', 'Подкатегория добавлена.');
    }

    public function subUpdate(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $sub = Subcategory::findOrFail($id);
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:2000',
        ]);
        $sub->name = $request->name;
        $sub->description = $request->description;
        $sub->is_active = $request->has('is_active');
        $sub->save();
        return back()->with('success', 'Подкатегория сохранена.');
    }

    public function subDestroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $sub = Subcategory::findOrFail($id);
        $hasOrders = Order::where('subcategory_id', $sub->id)->exists();
        $hasServices = ExecutorService::whereHas('service', function ($q) use ($sub) {
            $q->where('subcategory_id', $sub->id);
        })->exists();
        if ($hasOrders || $hasServices) {
            $sub->is_active = false;
            $sub->save();
            return back()->with('success', 'Есть связанные записи — подкатегория деактивирована.');
        }
        Service::where('subcategory_id', $sub->id)->delete();
        $sub->delete();
        return back()->with('success', 'Подкатегория удалена.');
    }

    // ---------- виды услуг ----------
    public function services(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $services = Service::query();
        if ($request->filled('q')) {
            $services->where('name', 'like', '%' . $request->q . '%');
        }
        $services = $services->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.services', compact('services'));
    }

    public function serviceCreate()
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $service = null;
        $subcategories = Subcategory::where('is_active', true)->whereHas('category', function ($q) {
            $q->where('is_active', true);
        })->get();
        return view('admin.service-form', compact('service', 'subcategories'));
    }

    public function serviceStore(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required|max:2000',
            'subcategory_id' => 'required|exists:subcategories,id,is_active,1',
        ]);
        $subcategory = Subcategory::with('category')->findOrFail($request->subcategory_id);
        if (!$subcategory->category->is_active) {
            return back()->withInput()->withErrors(['subcategory_id' => 'Категория неактивна.']);
        }
        $service = new Service();
        $service->name = $request->name;
        $service->description = $request->description;
        $service->subcategory_id = $request->subcategory_id;
        $service->save();
        return redirect()->route('admin.services')->with('success', 'Вид услуги добавлен.');
    }

    public function serviceEdit($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $service = Service::findOrFail($id);
        $subcategories = Subcategory::where('is_active', true)->whereHas('category', function ($q) {
            $q->where('is_active', true);
        })->get();
        return view('admin.service-form', compact('service', 'subcategories'));
    }

    public function serviceUpdate(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $service = Service::findOrFail($id);
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required|max:2000',
            'subcategory_id' => 'required|exists:subcategories,id,is_active,1',
        ]);
        $subcategory = Subcategory::with('category')->findOrFail($request->subcategory_id);
        if (!$subcategory->category->is_active) {
            return back()->withInput()->withErrors(['subcategory_id' => 'Категория неактивна.']);
        }
        $service->name = $request->name;
        $service->description = $request->description;
        $service->subcategory_id = $request->subcategory_id;
        $service->is_active = $request->has('is_active');
        $service->save();
        return redirect()->route('admin.services')->with('success', 'Вид услуги обновлён.');
    }

    // Удаление вида услуги вместе с предложениями исполнителей, которые на него ссылаются.
    public function serviceDestroy($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }

        $service = Service::with('executorServices')->findOrFail($id);

        // Внешний ключ executor_services.service_id запрещает удалить запись каталога,
        // пока на неё ссылаются предложения исполнителей. Удаляем их явно.
        foreach ($service->executorServices as $executorService) {
            if ($executorService->photo) {
                Storage::disk('public')->delete($executorService->photo);
            }
            $executorService->delete();
        }

        $service->delete();

        return redirect()->route('admin.services')
            ->with('success', 'Вид услуги и связанные предложения исполнителей удалены.');
    }

    public function serviceToggle($id)
    {
        if (!auth()->check() || auth()->user()->role != 'admin') {
            abort(403);
        }
        $service = Service::findOrFail($id);
        $service->is_active = !$service->is_active;
        $service->save();
        return back()->with('success', 'Статус вида услуги изменён.');
    }
}
