<?php
use app\controllers\AuthController;
use app\controllers\UserController;

// الصفحة الرئيسية = قائمة المستخدمين
$router->get('/', [UserController::class, 'index']);

// تسجيل الدخول والخروج
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout']);

// CRUD للمستخدمين
$router->get('/users', [UserController::class, 'index']);
$router->get('/users/create', [UserController::class, 'create']);
$router->post('/users/store', [UserController::class, 'store']);
$router->get('/users/edit', [UserController::class, 'edit']);
$router->post('/users/update', [UserController::class, 'update']);
$router->post('/users/delete', [UserController::class, 'delete']);
