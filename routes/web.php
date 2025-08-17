<?php


use App\Controllers\UserController;
use App\Core\Router;


$router=new Router();
// /blog-mvc/public/

// $router->get('/capstone4-mvc/public/posts',[PostController::class,'index']);

// $router->get('/capstone4-mvc/public/posts/create',[PostController::class,'create']);

// $router->post('/capstone4-mvc/public/posts',[PostController::class,'store']);


$router->get('/capstone4-mvc/public/users',[UserController::class,'index']);

$router->get('/capstone4-mvc/public/users/create',[UserController::class,'create']);

$router->post('/capstone4-mvc/public/users',[UserController::class,'store']);
