<?php
// بيانات الاتصال بالقاعدة
$host = "sql.freedb.tech";
$port = 3306;
$user = "freedb_labubu_user";
$pass = "2RNErNAh#mXBMyf";
$db   = "freedb_labubu";

// الاتصال بالقاعدة
$conn = new mysqli($host, $user, $pass, $db, $port);
if ($conn->connect_error) {
    die("فشل الاتصال بالقاعدة: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
echo "✅ تم الاتصال بالقاعدة بنجاح!<br>";

// إنشاء الجداول الأساسية
$sql = "

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  balance DECIMAL(15,2) DEFAULT 0,
  is_admin TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول الخطط
CREATE TABLE IF NOT EXISTS plans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50),
  tasks INT,
  interest DECIMAL(10,2),
  daily_profit DECIMAL(15,2),
  total_profit DECIMAL(15,2),
  price DECIMAL(15,2),
  img VARCHAR(255),
  color VARCHAR(10)
);

-- جدول خطط المستخدم
CREATE TABLE IF NOT EXISTS user_plans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  plan_id INT,
  last_claim_date DATE,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (plan_id) REFERENCES plans(id)
);

-- جدول المعاملات
CREATE TABLE IF NOT EXISTS transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  type ENUM('deposit','withdraw') NOT NULL,
  amount DECIMAL(15,2),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- جدول رهانات عجلة الحظ
CREATE TABLE IF NOT EXISTS bets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  bet_amount DECIMAL(15,2),
  result VARCHAR(50),
  win_amount DECIMAL(15,2),
  bet_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

";

if ($conn->multi_query($sql)) {
    echo "✅ تم إنشاء جميع الجداول الأساسية بنجاح!";
} else {
    echo "❌ خطأ أثناء إنشاء الجداول: " . $conn->error;
}

$conn->close();
?>
