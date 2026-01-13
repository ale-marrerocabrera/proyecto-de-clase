<?php
require_once "header.php";
require_once "../includes/lang.php";

function loginUser($username, $password)
{
    $database = new Database();
    $conn = $database->getConexion();

    $sql = "SELECT * FROM usuarios WHERE correo = ? OR nombre_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        return false;
    }

    if ($password !== $user['contraseña']) {
        return false;
    }

    return $user;
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $user = loginUser($username, $password);

    if ($user) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $user['nombre_usuario'];
        $_SESSION['is_admin'] = ($user['rol'] === 'ADMIN');

        header("location: index.php");
        exit;
    } else {
        echo "Usuario o contraseña incorrectos";
        echo $user;
    }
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