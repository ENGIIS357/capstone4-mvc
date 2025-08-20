<?php

namespace App\Models;

use PDO;
use App\core\App;

class User
{
    private $db;

    public function __construct()
    {
        // استدعاء الاتصال من config.php
        $this->db = App::get('db');
    }

    // ✅ إنشاء مستخدم جديد
    public function create($name, $email, $password, $role = 'user')
    {
        $sql = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)";
        $stmt = $this->db->prepare($sql);

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        return $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':password' => $hashedPassword,
            ':role'     => $role,
        ]);
    }

    // ✅ البحث عن مستخدم بواسطة الإيميل
    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ التحقق من تسجيل الدخول
    public function verifyLogin($email, $password)
    {
        $user = $this->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // ✅ جلب جميع المستخدمين
    public function all()
    {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
