<?php
include "services/database.php";
session_start();

$register_message = "";

if (isset($_SESSION["IsLogin"])){
    header('location: /dashboard.php');
}

if (isset($_POST["register"])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
     $sql = "INSERT INTO users (username, password) VALUES 
    ('$username', '$password')";

    if ($db->query($sql)) {
        $register_message = "REGISTER ACCOUNT SUCCESS";
    } else {
        $register_message = "REGISTER ACCOUNT FAILED";
    }   
    } catch (mysqli_sql_exception) {
        $register_message = "USERNAME ALREADY EXISTS, TRY ANOTHER ONE";
    }
    $db->close();
   
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>
    <?php include "layout/header.html" ?>
    <main>
        <h3>REGISTER ACCOUNT HERE</h3>
        <i> <?= $register_message ?> </i>
        <form action="register.php" method="POST">
            <input type="text" placeholder="username" name="username">
            <input type="password" placeholder="password" name="password">
            <button type="submit" name="register">Register Now!</button>
        </form>
    </main>

    <?php include "layout/footer.html" ?>
</body>
</html>