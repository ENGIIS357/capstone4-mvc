<?php
namespace app\config;

use PDO;

class Database {
    private static $instance = null;

    public static function getConnection() {
        if (self::$instance === null) {
            $host = "localhost";
            $db   = "capstone_mvc";   // اسم قاعدة البيانات
            $user = "root";           // اسم المستخدم (غيره حسب جهازك)
            $pass = "";               // كلمة المرور (غيره حسب جهازك)

            try {
                self::$instance = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (\PDOException $e) {
                die("❌ فشل الاتصال بقاعدة البيانات: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
