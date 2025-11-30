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


<form action="login.php" class="login" method="post">
    <div class="login__card form-group">
        <div class="login__title"><?php echo t("login") ?></div>
        <span class="form-label" ><?php echo t("username") ?></span>
        <input class="form-input" type="text" name="username" id="username">

        <span class="form-label"><?php echo t("password") ?></span>
        <input class="form-input" type="text" name="password" id="password">

        <button class="btn btn--full btn--primary mt-2"><?php echo t("login") ?></button>
    </div>
    

</form>






<?php require_once "footer.php"; ?>