<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require("conexion.php");

$errorMsg = "";
$nombreVal = "";
$tipoVal = "Bullying";
$mensajeVal = "";
$tiposPermitidos = ["Bullying", "Acoso", "Amenazas", "Otro"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombreVal  = trim(filter_input(INPUT_POST, "nombre") ?? "");
    $tipoVal    = trim(filter_input(INPUT_POST, "tipo") ?? "");
    $mensajeVal = trim(filter_input(INPUT_POST, "mensaje") ?? "");

    if (strlen($nombreVal) < 2 || strlen($nombreVal) > 80) {
        $errorMsg = "El nombre o alias debe tener entre 2 y 80 caracteres.";
    } elseif (!in_array($tipoVal, $tiposPermitidos)) {
        $errorMsg = "El tipo de situación seleccionado no es válido.";
    } elseif (strlen($mensajeVal) < 10 || strlen($mensajeVal) > 1000) {
        $errorMsg = "La descripción debe tener entre 10 y 1000 caracteres.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO formulario (nombre, tipo, mensaje) VALUES (:nombre, :tipo, :mensaje)");
        $stmt->execute([
            "nombre"  => $nombreVal,
            "tipo"    => $tipoVal,
            "mensaje" => $mensajeVal
        ]);

        header("Location: index2.php?enviado=1#denuncias-lista");
        exit;
    }
}

$enviadoOk = filter_input(INPUT_GET, "enviado", FILTER_SANITIZE_NUMBER_INT) === "1";

try {
    $stmtLista = $pdo->prepare("SELECT nombre, tipo, mensaje FROM formulario ORDER BY id DESC");
    $stmtLista->execute();
    $denuncias = $stmtLista->fetchAll();
} catch (PDOException $e) {
    $stmtLista = $pdo->prepare("SELECT nombre, tipo, mensaje FROM formulario");
    $stmtLista->execute();
    $denuncias = $stmtLista->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CBTis 49 Safe Place</title>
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
                    <p>Tu voz nos importa. No estás solo</p>
                </div>
            </div>
            <span class="header-badge">Plantel CBTis No. 49</span>
        </div>
    </header>

    <nav class="site-nav">
        <div class="nav-container">
            <button type="button" class="nav-toggle">Menú ☰</button>
            <div class="nav-links">
                <a href="index2.php" class="activo">Inicio</a>
                <a href="denuncias.php">Denuncias</a>
                <a href="cuestionario.php">Cuestionario</a>
                <a href="biografia.php">Sobre nosotros</a>
                <a href="contacto.php">Contacto</a>
            </div>
            <div class="nav-auth">
                <span class="usuario-activo">Hola, <?php echo htmlspecialchars($_SESSION["usuario_nombre"], ENT_QUOTES, "UTF-8"); ?></span>
                <a href="login.php?salir=1" class="nav-btn-outline">Cerrar sesión</a>
            </div>
        </div>
    </nav>

    <main>
        <section class="card">
            <div class="hero-grid">
                <div>
                    <h2>¡Bienvenido a tu lugar seguro!</h2>
                    <p>En <strong>CBTis 49 Safe Place</strong> queremos que todos los alumnos se sientan seguros, respetados y escuchados.</p>
                    <p>Si has vivido una situación de bullying, acoso o amenazas, este espacio es para ti.</p>
                    <div class="hero-actions">
                        <a href="#form-denuncia-seccion" class="boton">Realizar denuncia</a>
                        <a href="cuestionario.php" class="boton-secundario">Responder cuestionario</a>
                    </div>
                </div>
                <div class="hero-imagen-wrap">
                    <img src="../img/bullying.jpeg" alt="Apoyo entre estudiantes" class="imagen-bienvenida" onerror="this.onerror=null; this.src='apoyo-escolar.jpg';">
                    <p class="imagen-pie">Unidos por una escuela libre de violencia</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>Nuestros pilares de apoyo</h2>
            <div class="grid-3">
                <article class="imagen-card">
                    <img src="../img/apoyo-escolar.jpeg" alt="Acompañamiento estudiantil">
                    <div class="imagen-card-body">
                        <h3>Acompañamiento</h3>
                        <p>Fomentamos el apoyo entre compañeros para no guardar silencio.</p>
                    </div>
                </article>
                <article class="imagen-card">
                    <img src="../img/prevencion-bullying.jpeg" alt="Prevención escolar">
                    <div class="imagen-card-body">
                        <h3>Prevención</h3>
                        <p>Detectamos riesgos mediante reportes y encuestas confidenciales.</p>
                    </div>
                </article>
                <article class="imagen-card">
                    <img src="../img/orientacion-apoyo.jpeg" alt="Orientación educativa">
                    <div class="imagen-card-body">
                        <h3>Orientación</h3>
                        <p>Canalizamos cada caso con respeto hacia el personal autorizado.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="card" id="form-denuncia-seccion">
            <h2>Envía tu denuncia</h2>

            <?php if ($enviadoOk): ?>
                <div class="alerta alerta-exito">Tu denuncia fue registrada correctamente.</div>
            <?php endif; ?>

            <?php if ($errorMsg !== ""): ?>
                <div class="alerta alerta-error"><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>

            <form class="form-estandar" method="POST" action="index2.php">
                <label for="nombre-denuncia">Nombre o alias:</label>
                <input type="text" id="nombre-denuncia" name="nombre" minlength="2" maxlength="80" value="<?php echo htmlspecialchars($nombreVal, ENT_QUOTES, "UTF-8"); ?>" placeholder="Escribe tu nombre o un alias" required>

                <label for="tipo-denuncia">Tipo de situación:</label>
                <select id="tipo-denuncia" name="tipo" required>
                    <?php foreach ($tiposPermitidos as $opcion): ?>
                        <option value="<?php echo htmlspecialchars($opcion, ENT_QUOTES, "UTF-8"); ?>" <?php if ($tipoVal === $opcion) echo "selected"; ?>>
                            <?php echo htmlspecialchars($opcion, ENT_QUOTES, "UTF-8"); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="mensaje-denuncia">Describe lo que pasó:</label>
                <textarea id="mensaje-denuncia" name="mensaje" rows="4" minlength="10" maxlength="1000" placeholder="Cuéntanos qué ocurrió..." required><?php echo htmlspecialchars($mensajeVal, ENT_QUOTES, "UTF-8"); ?></textarea>

                <button type="submit">Enviar denuncia</button>
            </form>
        </section>

        <section class="card" id="denuncias-lista">
            <h2>Denuncias registradas</h2>
            <input type="search" id="buscar-denuncia" class="buscar-input" placeholder="Buscar denuncia...">

            <div class="table-responsive">
                <table class="tabla-denuncias" id="tabla-denuncias">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Mensaje</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($denuncias)): ?>
                            <?php foreach ($denuncias as $fila): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($fila["nombre"], ENT_QUOTES, "UTF-8"); ?></td>
                                    <td><span class="badge-tipo"><?php echo htmlspecialchars($fila["tipo"], ENT_QUOTES, "UTF-8"); ?></span></td>
                                    <td><?php echo nl2br(htmlspecialchars($fila["mensaje"], ENT_QUOTES, "UTF-8")); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3">Aún no hay denuncias registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="../img/logo-cbtis49.jpeg" alt="Logo CBTis 49">
                <span>CBTis 49 Safe Place | Unidos contra el bullying</span>
            </div>
            <div class="footer-links">
                <a href="index2.php">Inicio</a>
                <a href="denuncias.php">Denuncias</a>
                <a href="cuestionario.php">Cuestionario</a>
                <a href="biografia.php">Sobre nosotros</a>
                <a href="contacto.php">Contacto</a>
            </div>
        </div>
    </footer>

    <script src="app.js"></script>
</body>
</html>
