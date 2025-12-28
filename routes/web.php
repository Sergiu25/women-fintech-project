<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\SuccessStoryController;
use App\Http\Controllers\EventController;


Route::get('/', function () {
    return redirect()->route('members.index');
});


Route::get('/members', [MemberController::class, 'index'])->name('members.index');
Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
Route::post('/members', [MemberController::class, 'store'])->name('members.store');
Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');
Route::delete('/members/{id}', [MemberController::class, 'destroy'])->name('members.destroy');
Route::get('/members/export', [MemberController::class, 'export'])->name('members.export');
Route::get('/members/{id}', [MemberController::class, 'show'])->name('members.show');
Route::get('/members/{member}/success-stories/create',
    [SuccessStoryController::class, 'create'])
    ->name('success-stories.create');

Route::post('/members/{member}/success-stories',
    [SuccessStoryController::class, 'store'])
    ->name('success-stories.store');

Route::delete('/success-stories/{successStory}',
    [SuccessStoryController::class, 'destroy'])
    ->name('success-stories.destroy');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events', [EventController::class, 'store'])->name('events.store');

