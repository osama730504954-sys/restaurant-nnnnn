<?php
// reservation.php — احفظه داخل مجلد php/ أو root حسب الاستضافة
// إعدادات الاتصال بقاعدة البيانات
$host = "localhost";
$db   = "restaurant_db";
$user = "dbuser";
$pass = "dbpass";

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
  ]);
} catch (Exception $e) {
  die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = $_POST['name'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $date = $_POST['date'] ?? '';
  $people = intval($_POST['people'] ?? 1);

  $stmt = $pdo->prepare("INSERT INTO reservations (name, phone, res_date, people) VALUES (?, ?, ?, ?)");
  $stmt->execute([$name, $phone, $date, $people]);

  header("Location: /thankyou.html");
  exit;
}
?>
