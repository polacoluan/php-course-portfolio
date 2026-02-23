<?php

use App\Controllers\IndexController;
use App\Controllers\LoginController;
use App\Controllers\LogoutController;
use App\Controllers\Notes\CreateController;
use App\Controllers\Notes\DeleteController;
use App\Controllers\Notes\DisplayController;
use App\Controllers\Notes\IndexController as NotesIndexController;
use App\Controllers\Notes\UpdateController;
use App\Controllers\RegisterController;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\GuestMiddleware;
use Core\Route;

(new Route())
    ->get('/', IndexController::class, GuestMiddleware::class)
    ->get('/login', [LoginController::class, 'index'], GuestMiddleware::class)
    ->post('/login', [LoginController::class, 'login'], GuestMiddleware::class)
    ->get('/register', [RegisterController::class, 'index'], GuestMiddleware::class)
    ->post('/register', [RegisterController::class, 'register'], GuestMiddleware::class)

    ->get('/logout', LogoutController::class)
    ->get('/notes', NotesIndexController::class, AuthMiddleware::class)
    ->get('/notes/create', [CreateController::class, 'index'], AuthMiddleware::class)
    ->post('/notes/store', [CreateController::class, 'store'], AuthMiddleware::class)
    ->post('/notes/update', [UpdateController::class, 'update'], AuthMiddleware::class)
    ->post('/notes/delete', [DeleteController::class, 'delete'], AuthMiddleware::class)

    ->post('/show', [DisplayController::class, 'show'], AuthMiddleware::class)
    ->get('/hide', [DisplayController::class, 'hide'], AuthMiddleware::class)

    ->get('/confirm', [DisplayController::class, 'confirm'], AuthMiddleware::class)

    ->run();
