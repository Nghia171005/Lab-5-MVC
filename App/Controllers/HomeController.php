<?php
namespace App\Controllers;

use App\Models\Student;

class HomeController {
    public function index() {
        $message = "Xin chào, chào mừng đến với MVC!";
        $studentInfo = (new Student())->getInfo();

        require __DIR__ . "/../../view/home.php";
    }
}
