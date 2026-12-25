<?php
require 'db.php';
require 'layout.php';

$name = $email = $major = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();
    [$name, $email, $major] = studentInput();
    $errors = validateStudent($name, $email, $major);
    if (!$errors) {
        try {
            $query = $pdo->prepare('INSERT INTO students (name, email, major) VALUES (?, ?, ?)');
            $query->execute([$name, $email, $major]);
            flash('Student added successfully.');
            goHome();
        } catch (PDOException $error) {
            $errors[] = $error->getCode() === '23000'
                ? 'That email is already used by another student.'
                : 'Could not add the student. Please try again.';
        }
    }
}

pageStart('Add student');
showErrors($errors);
studentForm($name, $email, $major, 'Save student');
pageEnd();
