<?php
require 'db.php';
require 'layout.php';

$student = findStudent($pdo);
$name = $student['name'];
$email = $student['email'];
$major = $student['major'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkFormToken();
    [$name, $email, $major] = studentInput();
    $errors = validateStudent($name, $email, $major);
    if (!$errors) {
        try {
            $query = $pdo->prepare('UPDATE students SET name = ?, email = ?, major = ? WHERE id = ?');
            $query->execute([$name, $email, $major, $student['id']]);
            flash('Student updated successfully.');
            goHome();
        } catch (PDOException $error) {
            $errors[] = $error->getCode() === '23000'
                ? 'That email is already used by another student.'
                : 'Could not update the student. Please try again.';
        }
    }
}

pageStart('Edit student');
showErrors($errors);
studentForm($name, $email, $major, 'Save changes');
pageEnd();
