<?php
require_once "header.php";
require_once "../includes/lang.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if ($_POST["username"] == "admin" && $_POST["password"] == "admin123") {
        $_SESSION['is_admin'] = true;
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = "Admin";
    }
    if ($_POST["username"] == "user" && $_POST["password"] == "user123") {
        $_SESSION['is_admin'] = false;
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $_POST["username"];
    }

    header("location: index.php");
}
?>


<form action="login.php" method="post">
    <span><?php echo t("username") ?></span>
    <input type="text" name="username" id="username">

    <span><?php echo t("password") ?></span>
    <input type="text" name="password" id="password">
    <button><?php echo t("login") ?></button>

</form>






<?php require_once "footer.php"; ?>