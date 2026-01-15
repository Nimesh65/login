<?php
// session_start();
// require_once 'config.php';

// if(isset($_POST['register'])) {
//     $first_name = $_POST['first_name'];
//     $last_name = $_POST['last_name'];
//     $email = $_POST['email'];
//     $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

//     $checkEmail = $conn ->query("SELECT email FROM Users WHERE email = '$email'");
//     if($checkEmail->num_rows > 0){
//         $_SESSION['register_error'] = 'Email is already registered!';
//         $_SESSION['active_form'] = 'register';
//     }
//     else {

//         $conn-> query("INSERT Users (name,email,password) VALUES ('$name', '$email', '$password')");
//     }

//     header("Location: index.php");
//     exit();
// }

?>


<?php
session_start();
require_once 'config.php';

if (isset($_POST['register'])) {
    // Escape inputs to prevent SQL injection
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Password confirmation check first
    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Passwords do not match!";
        header("Location: index.php");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkEmail = $conn->query("SELECT email FROM Users WHERE email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        header("Location: index.php");
        exit();
    }

    // Combine first and last name (or insert separately if your DB has separate columns)
    $full_name = $first_name . ' ' . $last_name;

    // Insert into database (with INTO)
    $sql = "INSERT INTO Users (first_name,last_name,full_name, email, password) VALUES ('$first_name','$last_name','$full_name', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['register_success'] = "Registration successful! Please login.";
    } else {
        $_SESSION['register_error'] = "Database error: " . $conn->error;
    }

    header("Location: index.php");
    exit();
}
