<?php
// session_start();
// require_once 'config.php';

// $email = $_POST['email'];
// $password = $_POST['password'];

// $result = $conn-> query(("SELECT * FROM Users WHERE email ='$email'"));
// if ($result->num_rows > 0){
//     $user = $result->fetch_assoc();
//     if(password_verify($password, $user['password'])) {
//         $_SESSION['first_name'] = $user['first_name'];
//         $_SESSION['last_name'] = $user['last_name'];
//         $_SESSION['email'] = $user['email'];

//         header("Location: welcome.html");
//         exit();
//     }
// }

// $_SESSION['login_error'] = 'Incorrect email or password';
// $_SESSION['active_form'] = 'login';
// header("Location: index.php");
// exit();
?>


<?php
session_start();
require_once 'config.php';

if (!isset($_POST['email']) || !isset($_POST['password'])) {
    $_SESSION['login_error'] = 'Please enter email and password.';
    header("Location: index.php");
    exit();
}

$email = $conn->real_escape_string($_POST['email']);
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM Users WHERE email = '$email'");

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['full_name'] = $user['full_name'];
        header("Location: Tic-Tac-Toe/index.php");
        exit();
    }
}

// If login fails
$_SESSION['login_error'] = 'Incorrect email or password';
$_SESSION['active_form'] = 'login';
header("Location: index.php");
exit();
?>
