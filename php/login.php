<?php
session_start();
require("conexion.php");

if (isset($_GET["salir"]) && $_GET["salir"] === "1") {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit;
}

if (isset($_SESSION["usuario_id"])) {
    header("Location: index2.php");
    exit;
}

$errorMsg = "";
$exitoMsg = (filter_input(INPUT_GET, "registrado", FILTER_SANITIZE_NUMBER_INT) === "1")
    ? "Cuenta creada correctamente. Ya puedes iniciar sesión."
    : "";
$numeroControl = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeroControl = trim(filter_input(INPUT_POST, "numero_control") ?? "");
    $contrasena    = $_POST["contrasena"] ?? "";

    // Validación en PHP contra ' OR 1=1 -- y cadenas largas
    if (!preg_match("/^[0-9A-Za-z\-]{8,20}$/", $numeroControl)) {
        $errorMsg = "El número de control no tiene un formato válido.";
    } elseif (strlen($contrasena) < 8 || strlen($contrasena) > 64) {
        $errorMsg = "La contraseña debe tener entre 8 y 64 caracteres.";
    } else {
        $stmt = $pdo->prepare("SELECT id, nombre, grupo, contrasena FROM usuarios WHERE numero_control = :nc");
        $stmt->execute(["nc" => $numeroControl]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($contrasena, $usuario["contrasena"])) {
            $_SESSION["usuario_id"]     = $usuario["id"];
            $_SESSION["usuario_nombre"] = $usuario["nombre"];
            $_SESSION["usuario_grupo"]  = $usuario["grupo"];
            header("Location: index2.php");
            exit;
        } else {
            $errorMsg = "Número de control o contraseña incorrectos.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | CBTis 49 Safe Place</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <div class="header-brand">
                <img src="../img/logo-cbtis49.jpeg" alt="Logo CBTis 49" class="logo-cbtis">
                <img src="../img/logo.jpeg" alt="Logo Dians y Ximena - Contra el acoso" class="logo-img" onerror="this.style.display='none'">
                <div class="logo-texto">
                    <h1>CBTis 49 Safe Place</h1>
                    <p>Inicia sesión para entrar al espacio seguro</p>
                </div>
            </div>
            <span class="header-badge">Acceso Estudiantil</span>
        </div>
    </header>

    <main class="main-centrado">
        <section class="contenedor-auth">
            <h2>Iniciar sesión</h2>
            <p class="descripcion">Ingresa tus datos para ver la página.</p>

            <?php if ($errorMsg !== ""): ?>
                <div class="alerta alerta-error"><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>

            <?php if ($exitoMsg !== ""): ?>
                <div class="alerta alerta-exito"><?php echo htmlspecialchars($exitoMsg, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>

            <form class="form-estandar" action="login.php" method="POST">
                <label for="numero_control">Número de control</label>
                <input type="text" id="numero_control" name="numero_control" minlength="8" maxlength="20" pattern="[0-9A-Za-z\-]+" value="<?php echo htmlspecialchars($numeroControl, ENT_QUOTES, "UTF-8"); ?>" placeholder="Ingresa tu número de control" required>

                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" minlength="8" maxlength="64" placeholder="Ingresa tu contraseña" required>

                <button type="submit">Entrar</button>
            </form>

            <div class="auth-links">
                <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="../img/logo-cbtis49.jpeg" alt="Logo CBTis 49">
                <span>CBTis 49 Safe Place | Prevención del bullying</span>
            </div>
        </div>
    </footer>
</body>
</html>
