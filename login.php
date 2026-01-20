<?php
include "services/database.php";
session_start();
$login_message = "";

if (isset($_SESSION["IsLogin"])) {
    header('location: /dashboard.php');
}

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    


    $sql = "SELECT * FROM users WHERE username='$username' AND
    password = '$password'";
    
    $result = $db->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $_SESSION["username"] = $data["username"];
        $_SESSION["IsLogin"] = true;
       header("Location: /dashboard.php");
    } else {
        $login_message = "LOGIN FAILEDDDDDDD";
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/style.css">

</head>
<body>
<?php include "layout/header.html"; ?>

<h3>LOGIN</h3>
<i> <?= $login_message ?> </i>

<form action='login.php' method='POST'>
    <input type='text' name='username' placeholder='username'>
    <input type='password' name='password' placeholder='password'>
    <button type='submit' name='login'>Login Now!</button>
</form> 
<?php include "layout/footer.html"?>
</body>
</html>
