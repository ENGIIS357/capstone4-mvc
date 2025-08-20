<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\Session;

class AuthController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ✅ صفحة تسجيل الدخول
    public function loginForm()
    {
        require 'app/views/auth/login.php';
    }

    // ✅ تنفيذ تسجيل الدخول
    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->verifyLogin($email, $password);

        if ($user) {
            Session::set('user', $user);
            header("Location: /dashboard");
            exit;
        } else {
            $_SESSION['error'] = "❌ البريد أو كلمة المرور غير صحيحة";
            header("Location: /login");
            exit;
        }
    }

    // ✅ تسجيل الخروج
    public function logout()
    {
        Session::destroy();
        header("Location: /login");
        exit;
    }
}
