<?php


// use App\Http\Controllers\AuthController;
// use App\Http\Controllers\CartController;
// use App\Http\Controllers\CheckoutController;
// use App\Http\Controllers\Frontend\PageController;
// use App\Http\Controllers\HomeController;
// use App\Http\Controllers\OrderController;
// use App\Http\Controllers\ProfileController;
// use App\Http\Controllers\UserProductController;
// use App\Http\Controllers\WishlistController;
// use App\Models\User;
// use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', [PageController::class, 'index'])->name('home');
// Route::get('/history', [PageController::class, 'history'])->name('history');
// Route::get('/export', [PageController::class, 'export'])->name('export');
// Route::get('blogs', [PageController::class, 'blogs'])->name('blogs');

// Route::get('/register', [AuthController::class, 'showregister'])->name('register');
// Route::post('/register', [AuthController::class, 'processregister'])->name('register.store');
// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'processLogin'])->name('login.store');

// // Route::middleware(['auth'])->group(function () {
// Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add');
// Route::any('/remove-form-cart', [CartController::class, 'removeFromCart'])->name('cart.remove');
// Route::get('/my-cart', [CartController::class, 'index'])->name('cart.index');
// Route::get('/order-now/{data}', [CartController::class, 'order_now'])->name('cart.order_now');
// Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
// Route::get('/orders', [OrderController::class, 'showOrders'])->name('orders.index');
// Route::get('/orders/details', [OrderController::class, 'showOrderDetails'])->name('orders.details');
// Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
// Route::get('profile', [ProfileController::class, 'index'])->name('profile');
// Route::post('profile/update', [ProfileController::class, 'update'])->name('profile.update');
// Route::post('profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update.password');

// Route::get('/product', [UserProductController::class, 'index'])->name('product.index');
// Route::get('/product/{id}', [UserProductController::class, 'show'])->name('product.show');
// Route::get('/innercategory/{id}', [UserProductController::class, 'productsByInnercategory'])->name('product.byInnercategory');
// Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
// Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
// Route::post('/add-address', [AuthController::class, 'addAddress'])->name('address.store');
// // });

// Route::get('commands/{command?}', function ($command) {
//     Illuminate\Support\Facades\Artisan::call($command);
//     $outputs[$command] = Illuminate\Support\Facades\Artisan::output();
//     return $outputs;
// });



require __DIR__ . '/admin.php';
