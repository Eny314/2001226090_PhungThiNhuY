<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Student;

Route::get('/', function () {
    return redirect('/products');
});

// One To One – Bài 05
Route::get('/users', function () {
    $users = User::with('profile')->get();
    return view('users.index', compact('users'));
});

// CRUD Products – Bài 06 & 07
Route::resource('products', ProductController::class);

// Bài 08 – Query nâng cao
Route::get('/products/expensive', fn() => Product::where('price', '>', 100000)->get());
Route::get('/categories/count', fn() => Category::withCount('products')->get());
Route::get('/students/with-courses', fn() => Student::withCount('courses')->get());
