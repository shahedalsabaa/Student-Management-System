<?php
/* Copy the SQL below into phpMyAdmin's SQL tab (without the comment markers).
CREATE DATABASE IF NOT EXISTS student_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    major VARCHAR(100) NOT NULL
);

INSERT IGNORE INTO students (name, email, major) VALUES
('Ahmad Ali','ahmad@example.com','Computer Science'),
('Hala Omar','hala@example.com','Graphic Design'),
('Yousef Samir','yousef@example.com','Engineering'),
('Lina Nabil','lina@example.com','Information Technology'),
('Mariam Noor','mariam@example.com','Business'),
('Omar Adel','omar@example.com','Computer Science'),
('Sara Tamer','sara@example.com','Graphic Design'),
('Adam Hani','adam@example.com','Engineering'),
('Dina Saleh','dina@example.com','English'),
('Nour Khaled','nour@example.com','Accounting'),
('Salma Hasan','salma@example.com','Mathematics'),
('Zaid Amin','zaid@example.com','Information Technology');
*/

session_start();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function flash($message, $type = 'success') {
    $_SESSION['flash'] = [$message, $type];
}

function takeFlash() {
    $notice = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $notice;
}

function goHome() {
    header('Location: index.php', true, 303);
    exit;
}

function field($source, $key) {
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function studentInput() {
    return [field($_POST, 'name'), field($_POST, 'email'), field($_POST, 'major')];
}

function validateStudent($name, $email, $major) {
    $errors = [];
    if (!preg_match('/\A.{1,100}\z/us', $name)) $errors[] = 'Enter a name (1 to 100 characters).';
    if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }
    if (!preg_match('/\A.{1,100}\z/us', $major)) $errors[] = 'Enter a major (1 to 100 characters).';
    return $errors;
}

function findStudent($pdo) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id) {
        $query = $pdo->prepare('SELECT id, name, email, major FROM students WHERE id = ?');
        $query->execute([$id]);
        $student = $query->fetch();
        if ($student) return $student;
    }
    flash('Student not found.', 'error');
    goHome();
}

// Match a form POST to this session before changing any data.
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(32));

function checkFormToken() {
    if (!hash_equals($_SESSION['token'], field($_POST, 'token'))) {
        flash('Form expired. Please open it again and retry.', 'error');
        goHome();
    }
}

function tokenInput() {
    echo '<input type="hidden" name="token" value="' . e($_SESSION['token']) . '">';
}

// Local XAMPP defaults. Change the username or password if you set your own.
try {
    $pdo = new PDO('mysql:host=localhost;dbname=student_management;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $error) {
    http_response_code(500);
    require 'layout.php';
    pageStart('Database unavailable');
    showErrors(['Start MySQL and run the setup SQL from db.php in phpMyAdmin. Check the connection settings.']);
    pageEnd();
    exit;
}
