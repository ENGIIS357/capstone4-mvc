<?php

namespace App\Controllers;

use App\Models\User;

class UserController{

    function index(){
        $user=new User();

        $users=$user->all();
        // echo"1";
        require __DIR__.'/../views/users/index.php';
       
    }

    function show(){

    }

    function create(){
        // echo "1";
        require __DIR__.'/../views/users/create.php';
        // require __DIR__.'./../views/posts/create.php';
    }

    function store(){
        $user =new User();
        
        $user->create($_POST['name'],$_POST['email']);

        $this->index();
    }
}