<?php 
session_start();

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("Location: /index.php");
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
    <?php include 'layout/header.html' ?>

    <h3> WELCOME TO DASHBOARD <?= $_SESSION['username'] ?> </h3>

    <form action="dashboard.php"method="POST">
        <button type="submit" name="logout">LOGOUT</button>
    </form>

    <?php include 'layout/footer.html' ?>
</body>
</html>