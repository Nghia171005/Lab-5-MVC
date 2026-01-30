<?php
require __DIR__ . '/vendor/autoload.php';

use Faker\Factory;
use App\Models\Student;
use App\Controllers\HomeController;

// Test autoload (nếu muốn)
var_dump(class_exists('App\Models\Student'));
// die; // ← comment lại sau khi test

$faker = Factory::create('vi_VN');

echo "<h2>Thông tin ngẫu nhiên</h2>";
echo "👤 Tên: " . $faker->name . "<br>";
echo "🏠 Địa chỉ: " . $faker->address . "<br>";
echo "📧 Email: " . $faker->email . "<br><br>";

$sv = new Student();
echo $sv->getInfo();
echo "<hr>";

$page = $_GET['page'] ?? 'home';

if ($page === 'home') {
    $controller = new HomeController();
    $controller->index();
} else {
    echo "404 - Page Not Found";
}


require 'vendor/autoload.php';
use App\Controllers\ProductController;

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        (new HomeController())->index();
        break;
    case 'products':
        (new ProductController())->index();
        break;
    default:
        echo "404 - Page Not Found";
}
