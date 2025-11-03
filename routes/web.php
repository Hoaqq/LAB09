    <?php

    use App\Http\Controllers\ArticleController;
    use App\Http\Controllers\ProfileController;
    use Illuminate\Support\Facades\Route;

    // 🏠 Trang chủ
    Route::get('/', function () {
        return view('welcome');
    });

    // 📊 Dashboard (chỉ khi đăng nhập + xác minh email)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    // 👤 Profile (Laravel Breeze / Jetstream)
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | 📰 Articles Routes (Bài 5)
    |--------------------------------------------------------------------------
    | - Ai cũng xem được danh sách / chi tiết bài viết.
    | - Chỉ user đăng nhập + verified mới tạo, sửa, xoá.
    | - Policy kiểm tra quyền tác giả / admin.
    */

    // Đăng ký tất cả các route cho ArticleController
    // Middleware sẽ được áp dụng bên trong constructor của controller
    Route::resource('articles', ArticleController::class);
    // Route này yêu cầu đăng nhập VÀ đã xác minh email
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::resource('articles', ArticleController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);
    });




    // File: routes/web.php
    use Illuminate\Http\Request;

    Route::post('/webhook/test', function (Request $request) {
        return response()->json([
            'message' => 'Webhook received!',
            'data' => $request->all()
        ]);
    });

    // ✅ Route test admin đặt TRƯỚC require auth.php (Nếu muốn test cái này phải đóng dòng 
    //======implements MustVerifyEmail=====//
    // Nếu xác thực mail trong User.php)
    Route::middleware(['auth', 'can:admin'])->get('/admin-test', function () {
        return "Xin chào ADMIN!";
    });





    require __DIR__ . '/auth.php';
