<?php
session_start();
if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

</head>

<body style="display: flex; justify-content: center; align-items: center; height: 100vh; gap: 15px;">

    <h1 class="name">
    </h1>
    <button type="button" class="btn btn-outline-primary logout_btn">Log Out</button>
    <script src="welcome.js"></script>
</body>

</html>