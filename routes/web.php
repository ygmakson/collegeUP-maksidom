<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExecutorController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

// ---------- Публичные страницы ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{id}', [PageController::class, 'service'])->name('service');
Route::get('/executors', [PageController::class, 'executors'])->name('executors');
Route::get('/executors/{id}', [PageController::class, 'executor'])->name('executor');
Route::get('/how', [PageController::class, 'how'])->name('how');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::post('/contacts', [PageController::class, 'contactSend'])->name('contacts.send');

// ---------- Регистрация и вход ----------
Route::get('/register', [UserController::class, 'registerForm'])->name('register');
Route::post('/register', [UserController::class, 'register']);
Route::get('/login', [UserController::class, 'loginForm'])->name('login');
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// ---------- Для любого авторизованного ----------
Route::get('/cabinet', [UserController::class, 'cabinet'])->name('cabinet');
Route::get('/profile', [UserController::class, 'profile'])->name('profile');
Route::put('/profile', [UserController::class, 'profileUpdate'])->name('profile.update');

Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
Route::post('/notices/read-all', [NoticeController::class, 'readAll'])->name('notices.readAll');
Route::get('/notices/{id}/read', [NoticeController::class, 'read'])->name('notices.read');

Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/{id}', [TicketController::class, 'show'])->name('tickets.show');
Route::post('/tickets/{id}/reply', [TicketController::class, 'reply'])->name('tickets.reply');

// ---------- Заказчик ----------
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit');
Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update');
Route::post('/orders/{id}/selecting', [OrderController::class, 'selecting'])->name('orders.selecting');
Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
Route::post('/orders/{orderId}/offers/{offerId}/accept', [OrderController::class, 'accept'])->name('orders.accept');
Route::post('/orders/{orderId}/stages/{stageId}/ok', [OrderController::class, 'stageOk'])->name('orders.stage.ok');
Route::post('/orders/{orderId}/stages/{stageId}/back', [OrderController::class, 'stageBack'])->name('orders.stage.back');
Route::post('/orders/{id}/done', [OrderController::class, 'done'])->name('orders.done');
Route::post('/orders/{id}/back', [OrderController::class, 'back'])->name('orders.back');
Route::post('/orders/{id}/review', [OrderController::class, 'review'])->name('orders.review');

// ---------- Исполнитель ----------
Route::get('/executor/profile', [ExecutorController::class, 'profile'])->name('executor.profile');
Route::put('/executor/profile', [ExecutorController::class, 'profileUpdate'])->name('executor.profile.update');
Route::post('/executor/submit', [ExecutorController::class, 'submit'])->name('executor.submit');
Route::post('/executor/portfolio', [ExecutorController::class, 'portfolioAdd'])->name('executor.portfolio.add');
Route::delete('/executor/portfolio/{id}', [ExecutorController::class, 'portfolioDelete'])->name('executor.portfolio.delete');

Route::get('/executor/services', [ExecutorController::class, 'services'])->name('executor.services');
Route::get('/executor/services/create', [ExecutorController::class, 'serviceCreate'])->name('executor.services.create');
Route::post('/executor/services', [ExecutorController::class, 'serviceStore'])->name('executor.services.store');
Route::get('/executor/services/{id}/edit', [ExecutorController::class, 'serviceEdit'])->name('executor.services.edit');
Route::put('/executor/services/{id}', [ExecutorController::class, 'serviceUpdate'])->name('executor.services.update');
Route::delete('/executor/services/{id}', [ExecutorController::class, 'serviceDelete'])->name('executor.services.delete');
Route::get('/executor/reviews', [WorkController::class, 'reviews'])->name('executor.reviews');

Route::get('/executor/available', [WorkController::class, 'available'])->name('work.available');
Route::get('/executor/available/{id}', [WorkController::class, 'availableShow'])->name('work.available.show');
Route::post('/executor/available/{orderId}/offer', [WorkController::class, 'offerStore'])->name('work.offers.store');
Route::get('/executor/offers', [WorkController::class, 'offers'])->name('work.offers');
Route::get('/executor/offers/{id}/edit', [WorkController::class, 'offerEdit'])->name('work.offers.edit');
Route::put('/executor/offers/{id}', [WorkController::class, 'offerUpdate'])->name('work.offers.update');
Route::post('/executor/offers/{id}/withdraw', [WorkController::class, 'offerWithdraw'])->name('work.offers.withdraw');

Route::get('/executor/orders', [WorkController::class, 'orders'])->name('work.orders');
Route::get('/executor/orders/{id}', [WorkController::class, 'show'])->name('work.show');
Route::post('/executor/orders/{orderId}/stages', [WorkController::class, 'stageStore'])->name('work.stage.store');
Route::put('/executor/orders/{orderId}/stages/{stageId}', [WorkController::class, 'stageUpdate'])->name('work.stage.update');
Route::post('/executor/orders/{orderId}/stages/{stageId}/start', [WorkController::class, 'stageStart'])->name('work.stage.start');
Route::post('/executor/orders/{orderId}/stages/{stageId}/send', [WorkController::class, 'stageSend'])->name('work.stage.send');
Route::post('/executor/orders/{id}/send', [WorkController::class, 'orderSend'])->name('work.order.send');

// ---------- Администратор (/admin) ----------
Route::get('/admin', [AdminController::class, 'users']); // /admin открывает список пользователей
Route::get('/admin/stats', [AdminController::class, 'stats'])->name('admin.stats');

Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/users/{id}', [AdminController::class, 'userShow'])->name('admin.users.show');
Route::get('/admin/users/{id}/edit', [AdminController::class, 'userEdit'])->name('admin.users.edit');
Route::put('/admin/users/{id}', [AdminController::class, 'userUpdate'])->name('admin.users.update');
Route::post('/admin/users/{id}/block', [AdminController::class, 'userBlock'])->name('admin.users.block');
Route::post('/admin/users/{id}/unblock', [AdminController::class, 'userUnblock'])->name('admin.users.unblock');

Route::get('/admin/executors', [AdminController::class, 'executors'])->name('admin.executors');
Route::get('/admin/executors/{id}', [AdminController::class, 'executorShow'])->name('admin.executors.show');
Route::post('/admin/executors/{id}/approve', [AdminController::class, 'executorApprove'])->name('admin.executors.approve');
Route::post('/admin/executors/{id}/reject', [AdminController::class, 'executorReject'])->name('admin.executors.reject');
Route::post('/admin/executors/{id}/suspend', [AdminController::class, 'executorSuspend'])->name('admin.executors.suspend');
Route::post('/admin/executors/{id}/resume', [AdminController::class, 'executorResume'])->name('admin.executors.resume');

Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
Route::get('/admin/orders/{id}', [AdminController::class, 'orderShow'])->name('admin.orders.show');
Route::post('/admin/orders/{id}/block', [AdminController::class, 'orderBlock'])->name('admin.orders.block');
Route::post('/admin/orders/{id}/unblock', [AdminController::class, 'orderUnblock'])->name('admin.orders.unblock');

Route::get('/admin/reviews', [AdminController::class, 'reviews'])->name('admin.reviews');
Route::post('/admin/reviews/{id}/hide', [AdminController::class, 'reviewHide'])->name('admin.reviews.hide');
Route::post('/admin/reviews/{id}/restore', [AdminController::class, 'reviewRestore'])->name('admin.reviews.restore');

Route::get('/admin/tickets', [AdminController::class, 'tickets'])->name('admin.tickets');
Route::get('/admin/tickets/{id}', [AdminController::class, 'ticketShow'])->name('admin.tickets.show');
Route::post('/admin/tickets/{id}/reply', [AdminController::class, 'ticketReply'])->name('admin.tickets.reply');

Route::get('/admin/contacts', [AdminController::class, 'contacts'])->name('admin.contacts');
Route::post('/admin/contacts/{id}/read', [AdminController::class, 'contactRead'])->name('admin.contacts.read');

Route::get('/admin/categories', [CategoryController::class, 'index'])->name('admin.categories');
Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
Route::post('/admin/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
Route::get('/admin/categories/{id}', [CategoryController::class, 'show'])->name('admin.categories.show');
Route::get('/admin/categories/{id}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
Route::put('/admin/categories/{id}', [CategoryController::class, 'update'])->name('admin.categories.update');
Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');
Route::post('/admin/categories/{categoryId}/sub', [CategoryController::class, 'subStore'])->name('admin.sub.store');
Route::put('/admin/sub/{id}', [CategoryController::class, 'subUpdate'])->name('admin.sub.update');
Route::delete('/admin/sub/{id}', [CategoryController::class, 'subDestroy'])->name('admin.sub.destroy');

Route::get('/admin/services', [CategoryController::class, 'services'])->name('admin.services');
Route::get('/admin/services/create', [CategoryController::class, 'serviceCreate'])->name('admin.services.create');
Route::post('/admin/services', [CategoryController::class, 'serviceStore'])->name('admin.services.store');
Route::get('/admin/services/{id}/edit', [CategoryController::class, 'serviceEdit'])->name('admin.services.edit');
Route::put('/admin/services/{id}', [CategoryController::class, 'serviceUpdate'])->name('admin.services.update');
Route::post('/admin/services/{id}/toggle', [CategoryController::class, 'serviceToggle'])->name('admin.services.toggle');
