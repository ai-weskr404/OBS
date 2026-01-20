<?php

session_start();

if (isset($_POST['email']) && isset($_POST['password'])) {

#Database
include "../db_conn.php";

#Helper
include "func-validation.php";

$email = $_POST['email'];
$password = $_POST['password'];


is_empty($email, "Email", "../login.php", "error", "");
is_empty($password, "Password", "../login.php", "error", "");

#Search for email
$sql = "SELECT * FROM admin WHERE email=?";

$stmt = $conn->prepare($sql);
$stmt->execute([$email]);

#if email exists
if ($stmt->rowCount() === 1) {
    $user = $stmt->fetch();

    $user_id = $user['id'];
    $user_email = $user['email'];
    $user_password = $user['password'];

    if ($email === $user_email) {
        if (password_verify($password, $user_password)) {
          $_SESSION['user_id'] = $user_id;
          $_SESSION['user_email'] = $user_email;
          $_SESSION['user_password'] = $user_password;
          header("Location: ../admin.php");

        } else {
            $em = "Incorrect Username or Password";
            header("Location: ../login.php?error=$em");
        }

    } else {
        $em = "Incorrect Username or Password";
        header("Location: ../login.php?error=$em");
    }
} else {
    $em = "Incorrect Username or Password";
    header("Location: ../login.php?error=$em");
}
} else {

#Redirect
header("Location: ../login.php");
}