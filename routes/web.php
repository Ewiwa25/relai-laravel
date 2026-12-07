<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RelaiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::patch('/preferences', [RelaiController::class, 'updatePreferences'])->name('relai.preferences');
    Route::post('/push/subscribe', [RelaiController::class, 'storePushSubscription'])->name('relai.push.subscribe');
    Route::post('/push/unsubscribe', [RelaiController::class, 'destroyPushSubscription'])->name('relai.push.unsubscribe');
    Route::post('/push/test', [RelaiController::class, 'testPushNotification'])->name('relai.push.test');

    Route::get('/', [RelaiController::class, 'home'])->name('relai.home');
    Route::post('/kelas', [RelaiController::class, 'storeClassroom'])->name('relai.store');
    Route::post('/kelas/gabung', [RelaiController::class, 'joinClassroom'])->name('relai.join');

    Route::get('/kelas/{classroom}', [RelaiController::class, 'showClass'])->name('relai.class');
    Route::delete('/kelas/{classroom}', [RelaiController::class, 'destroyClassroom'])->name('relai.destroy');
    Route::post('/kelas/{classroom}/keluar', [RelaiController::class, 'leaveClassroom'])->name('relai.leave');
    Route::post('/kelas/{classroom}/pindah-ketua', [RelaiController::class, 'transferLeader'])->name('relai.transferLeader');
    Route::post('/kelas/{classroom}/undang', [RelaiController::class, 'inviteMember'])->name('relai.invite');
    Route::delete('/kelas/{classroom}/anggota/{user}', [RelaiController::class, 'kickMember'])->name('relai.kickMember');

    Route::post('/kelas/{classroom}/tugas', [RelaiController::class, 'storeTask'])->name('relai.tasks.store');
    Route::patch('/kelas/{classroom}/tugas/{task}', [RelaiController::class, 'updateTask'])->name('relai.tasks.update');
    Route::patch('/kelas/{classroom}/tugas/{task}/toggle', [RelaiController::class, 'toggleTask'])->name('relai.tasks.toggle');
    Route::delete('/kelas/{classroom}/tugas/{task}', [RelaiController::class, 'destroyTask'])->name('relai.tasks.destroy');

    Route::post('/kelas/{classroom}/info', [RelaiController::class, 'storePost'])->name('relai.posts.store');
    Route::patch('/kelas/{classroom}/info/{post}', [RelaiController::class, 'updatePost'])->name('relai.posts.update');
    Route::post('/kelas/{classroom}/info/{post}/vote', [RelaiController::class, 'votePoll'])->name('relai.posts.vote');
    Route::patch('/kelas/{classroom}/checklist/{item}/toggle', [RelaiController::class, 'toggleCheckItem'])->name('relai.posts.check');
    Route::delete('/kelas/{classroom}/info/{post}', [RelaiController::class, 'destroyPost'])->name('relai.posts.destroy');

    Route::post('/kelas/{classroom}/jadwal', [RelaiController::class, 'storeSchedule'])->name('relai.schedules.store');
    Route::patch('/kelas/{classroom}/jadwal/{schedule}', [RelaiController::class, 'updateSchedule'])->name('relai.schedules.update');
    Route::delete('/kelas/{classroom}/jadwal/{schedule}', [RelaiController::class, 'destroySchedule'])->name('relai.schedules.destroy');
});
