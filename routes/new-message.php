<?php

use App\Http\Controllers\NewMessageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/new-message', [NewMessageController::class, 'index'])->name('new-message.index');

    Route::post('/send-message', [NewMessageController::class, 'sendMessage'])->name('new-message.send');

});