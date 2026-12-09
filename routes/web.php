<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MetricsController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\WasteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pencarian', [HomeController::class, 'search'])->name('search');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');

Route::get('/kategori', [CategoryController::class, 'index'])->name('kategori.index');
Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('kategori.show');

Route::get('/sampah/{slug}', [WasteController::class, 'show'])->name('sampah.show');

Route::get('/panduan', [GuideController::class, 'index'])->name('panduan.index');
Route::get('/panduan/{slug}', [GuideController::class, 'show'])->name('panduan.show');

Route::get('/lokasi', [LocationController::class, 'index'])->name('lokasi.index');
Route::get('/lokasi/{slug}', [LocationController::class, 'show'])->name('lokasi.show');

Route::get('/scan', [ScanController::class, 'index'])->name('scan');
Route::get('/scan/health', [ScanController::class, 'health'])->name('scan.health');
Route::post('/scan/predict', [ScanController::class, 'predict'])->name('scan.predict');
Route::post('/scan/demo', [ScanController::class, 'simulateDemo'])->name('scan.demo');
Route::post('/scan/feedback', [ScanController::class, 'feedback'])->name('scan.feedback');

Route::get('/kuis/{phase}', [QuizController::class, 'show'])->name('kuis');
Route::post('/kuis/{phase}', [QuizController::class, 'submit'])->name('kuis.submit');

Route::get('/metrik', [MetricsController::class, 'index'])->name('metrik');
