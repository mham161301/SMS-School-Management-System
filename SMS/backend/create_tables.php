<?php
// backend/create_tables.php
// Run this once to create database & tables. After running, remove or protect this file.

$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "sms_system";

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Create database if not exists
$mysqli->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$mysqli->select_db($DB_NAME);

// Tables
$queries = [];

// users: for login (role, username, password_hash)
$queries[] = "CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role ENUM('principal','teacher','student','clerk') NOT NULL,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// students table
$queries[] = "CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  roll_no VARCHAR(50) NOT NULL UNIQUE,
  address TEXT,
  email VARCHAR(150),
  contact VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// teachers table (basic)
$queries[] = "CREATE TABLE IF NOT EXISTS teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  subject VARCHAR(100),
  email VARCHAR(150),
  contact VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// notices table
$queries[] = "CREATE TABLE IF NOT EXISTS notices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  target ENUM('Teachers','Students','Both') NOT NULL,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// assignments table (uploaded by teacher)
$queries[] = "CREATE TABLE IF NOT EXISTS assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  due_date DATE,
  file_path VARCHAR(255),
  teacher_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// submissions table (students)
$queries[] = "CREATE TABLE IF NOT EXISTS submissions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  assignment_id INT NOT NULL,
  student_id INT NOT NULL,
  file_path VARCHAR(255),
  description TEXT,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// attendance (simple)
$queries[] = "CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class_name VARCHAR(100),
  attendance_date DATE,
  file_path VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;";

// Execute queries
foreach ($queries as $q) {
    if (!$mysqli->query($q)) {
        echo "Error: " . $mysqli->error . "<br>";
    }
}

// Insert default users (only if not exists)
$defaults = [
    ['role' => 'principal', 'username' => 'principal', 'password' => 'p123'],
    ['role' => 'teacher', 'username' => 'teacher', 'password' => 't123'],
    ['role' => 'student', 'username' => 'student', 'password' => 's123'],
    ['role' => 'clerk', 'username' => 'clerk', 'password' => 'c123'],
];

$insertStmt = $mysqli->prepare("INSERT IGNORE INTO users (role, username, password_hash) VALUES (?, ?, ?)");
foreach ($defaults as $d) {
    $hash = password_hash($d['password'], PASSWORD_DEFAULT);
    $insertStmt->bind_param("sss", $d['role'], $d['username'], $hash);
    $insertStmt->execute();
}
$insertStmt->close();

echo "Database & tables created (or already exist). Default users inserted.<br>";
echo "Default credentials example: principal / p123 (change these later!).";
$mysqli->close();
?>
