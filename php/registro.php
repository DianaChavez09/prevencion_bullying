<?php
session_start();
require("conexion.php");

if (isset($_SESSION["usuario_id"])) {
    header("Location: index2.php");
    exit;
}

$errorMsg = "";
$nombre = "";
$numeroControl = "";
$grupo = "";
$genero = "";
$correo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre        = trim(filter_input(INPUT_POST, "nombre") ?? "");
    $numeroControl = trim(filter_input(INPUT_POST, "numero_control") ?? "");
    $grupo         = trim(filter_input(INPUT_POST, "grupo") ?? "");
    $genero        = trim(filter_input(INPUT_POST, "genero") ?? "");
    $correo        = trim(filter_input(INPUT_POST, "correo", FILTER_SANITIZE_EMAIL) ?? "");
    $contrasena    = $_POST["contrasena"] ?? "";
    $confirmar     = $_POST["confirmar"] ?? "";

    // Validación en PHP (Capa 2)
    if (!preg_match("/^[a-zA-ZÁÉÍÓÚáéíóúÑñ\s]{3,100}$/", $nombre)) {
        $errorMsg = "El nombre solo debe tener letras y espacios (mínimo 3).";
    } elseif (!preg_match("/^[0-9A-Za-z\-]{8,20}$/", $numeroControl)) {
        $errorMsg = "El número de control debe tener entre 8 y 20 caracteres válidos.";
    } elseif (!preg_match("/^[0-9A-Za-z]{2,10}$/", $grupo)) {
        $errorMsg = "El grupo debe tener formato válido (ejemplo: 4A).";
    } elseif ($genero !== "Hombre" && $genero !== "Mujer") {
        $errorMsg = "Selecciona si eres hombre o mujer.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 120) {
        $errorMsg = "Formato de correo electrónico no válido.";
    } elseif (strlen($contrasena) < 8 || strlen($contrasena) > 64) {
        $errorMsg = "La contraseña debe tener entre 8 y 64 caracteres.";
    } elseif ($contrasena !== $confirmar) {
        $errorMsg = "Las contraseñas no coinciden.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE numero_control = :nc OR correo = :correo");
        $stmt->execute(["nc" => $numeroControl, "correo" => $correo]);

        if ($stmt->fetch()) {
            $errorMsg = "Ese número de control o correo ya está registrado.";
        } else {
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $stmtInsert = $pdo->prepare(
                "INSERT INTO usuarios (nombre, numero_control, grupo, genero, correo, contrasena)
                 VALUES (:nombre, :nc, :grupo, :genero, :correo, :contrasena)"
            );
            $stmtInsert->execute([
                "nombre"     => $nombre,
                "nc"         => $numeroControl,
                "grupo"      => strtoupper($grupo),
                "genero"     => $genero,
                "correo"     => $correo,
                "contrasena" => $hash
            ]);

            header("Location: login.php?registrado=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | CBTis 49 Safe Place</title>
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
                    <p>Crea tu cuenta para acceder a la página</p>
                </div>
            </div>
            <span class="header-badge">Registro Estudiantil</span>
        </div>
    </header>

    <main class="main-centrado">
        <section class="contenedor-auth">
            <h2>Crear cuenta</h2>
            <p class="descripcion">Regístrate para entrar al sistema.</p>

            <?php if ($errorMsg !== ""): ?>
                <div class="alerta alerta-error"><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>

            <div id="alerta-registro" class="alerta oculto"></div>

            <form id="form-registro" class="form-estandar" action="registro.php" method="POST">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" minlength="3" maxlength="100" value="<?php echo htmlspecialchars($nombre, ENT_QUOTES, "UTF-8"); ?>" placeholder="Escribe tu nombre completo" required>

                <label for="numero_control">Número de control</label>
                <input type="text" id="numero_control" name="numero_control" minlength="8" maxlength="20" pattern="[0-9A-Za-z\-]+" value="<?php echo htmlspecialchars($numeroControl, ENT_QUOTES, "UTF-8"); ?>" placeholder="Ingresa tu número de control" required>

                <label for="grupo">Grupo</label>
                <input type="text" id="grupo" name="grupo" minlength="2" maxlength="10" pattern="[0-9A-Za-z]+" value="<?php echo htmlspecialchars($grupo, ENT_QUOTES, "UTF-8"); ?>" placeholder="Ejemplo: 4A" required>

                <label for="genero">Sexo</label>
                <select id="genero" name="genero" required>
                    <option value="" disabled <?php if ($genero === "") echo "selected"; ?>>Selecciona una opción</option>
                    <option value="Hombre" <?php if ($genero === "Hombre") echo "selected"; ?>>Hombre</option>
                    <option value="Mujer" <?php if ($genero === "Mujer") echo "selected"; ?>>Mujer</option>
                </select>

                <label for="correo">Correo electrónico</label>
                <input type="email" id="correo" name="correo" maxlength="120" value="<?php echo htmlspecialchars($correo, ENT_QUOTES, "UTF-8"); ?>" placeholder="ejemplo@correo.com" required>

                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" minlength="8" maxlength="64" placeholder="Mínimo 8 caracteres" required>

                <label for="confirmar">Confirmar contraseña</label>
                <input type="password" id="confirmar" name="confirmar" minlength="8" maxlength="64" placeholder="Repite tu contraseña" required>

                <button type="submit">Crear cuenta</button>
            </form>

            <div class="auth-links">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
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

    <script src="app.js"></script>
</body>
</html>
