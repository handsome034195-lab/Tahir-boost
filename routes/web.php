<?php
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('home');
});

use App\Models\Order;

Route::get('/dashboard', function () {

    $totalOrders = Order::where('user_id', auth()->id())->count();
$balance = auth()->user()->balance;
    $pendingOrders = Order::where('user_id', auth()->id())
        ->where('status', 'Pending')
        ->count();

    $completedOrders = Order::where('user_id', auth()->id())
        ->where('status', 'Completed')
        ->count();

return view('dashboard', compact(
    'balance',
    'totalOrders',
    'pendingOrders',
    'completedOrders'
));
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
use App\Http\Controllers\OrderController;

Route::middleware(['auth'])->group(function () {
Route::get('/add-funds', [PaymentController::class, 'create'])->name('payments.create');
Route::post('/add-funds', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');

    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/status/{id}', [OrderController::class, 'status'])->name('orders.status');
Route::delete('/orders/delete/{id}', [OrderController::class, 'delete'])->name('orders.delete');
Route::get('/orders/edit/{id}', [OrderController::class, 'edit'])->name('orders.edit');
Route::post('/orders/update/{id}', [OrderController::class, 'update'])->name('orders.update');
});
require __DIR__.'/auth.php';
use App\Http\Controllers\Admin\ServiceController;

Route::middleware(['auth'])->group(function () {
    Route::resource('services', ServiceController::class);
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/orders', [OrderController::class, 'adminIndex'])->name('admin.orders');
Route::get('/admin/users', [AdminController::class, 'users']);



Route::get('/admin/payments', [AdminPaymentController::class, 'index'])->name('admin.payments');


Route::post('/admin/payments/{id}/approve', [AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
Route::post('/admin/payments/{id}/reject', [AdminPaymentController::class, 'reject'])->name('admin.payments.reject');
Route::get('/admin/users/delete/{id}', [AdminController::class, 'deleteUser']);
Route::get('/admin/settings', [AdminController::class, 'settings']);
Route::post('/admin/users/{id}/add-balance', [AdminController::class, 'addBalance']);
Route::post('/admin/users/{id}/deduct-balance', [AdminController::class, 'deductBalance']);
});
