<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionsController;

// Auth Routes (ไม่จำเป็นต้องมีการตรวจสอบสิทธิ์)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Routes ที่ต้อง Login เท่านั้น
Route::middleware('auth')->group(function () {
    
    // หน้าหลัก (Dashboard/Index)
    Route::get('/', [TransactionsController::class, 'index'])->name('index');
    
    // เพิ่ม redirect สำหรับ /index เพื่อให้สอดคล้องกับ '/'
    Route::get('/index', function () {
        return redirect()->route('index');
    });
    
    // ฟอร์มเพิ่มรายการ
    Route::get('/add-income', [TransactionsController::class, 'showAddIncomeForm'])->name('add_income');
    Route::get('/add-expense', [TransactionsController::class, 'showAddExpenseForm'])->name('add_expense');
    
    // บันทึกข้อมูล (ใช้ชื่อมาตรฐาน transaction.store)
    Route::post('/transaction/store', [TransactionsController::class, 'store'])->name('transaction.store');
    
    // แก้ไขข้อมูล
    // ฟอร์มแก้ไข (ใช้ชื่อมาตรฐาน transaction.edit)
    Route::get('/transactions/edit/{id}', [TransactionsController::class, 'showEditForm'])
        ->name('edit_transaction'); 
    
    // อัปเดตข้อมูล
    Route::put('/transaction/update/{id}', [TransactionsController::class, 'update'])->name('transaction.update');
    
    // ลบข้อมูล (ใช้ชื่อมาตรฐาน transaction.destroy)
    Route::delete('/transaction/delete/{id}', [TransactionsController::class, 'destroy'])
        ->name('delete_transaction'); 

        // Routes สำหรับจัดการหมวดหมู่
// Routes สำหรับจัดการหมวดหมู่
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});