<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../login.php';

class LoginTest extends TestCase {

    public function testKosong() {
        $this->assertEquals("Username dan password wajib diisi!", login("", ""));
    }

    public function testLoginGagal() {
        $this->assertEquals("Login gagal", login("admin", "salah"));
    }
    
    public function testLoginBerhasil() {
        $this->assertEquals("Login berhasil", login("admin", "1234"));
    }
}


// Praktik
// - folder aplikasi project-login-full
// - database
// - install PHPUnit

// tools:
// - VS Code
// - Web server (xampp/wamp server) & MySQL
// - CMD
?>

