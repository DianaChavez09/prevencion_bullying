<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require("conexion.php");

$preguntas = [
    1  => "¿Has informado a una persona adulta después de presenciar bullying?",
    2  => "¿Crees que quienes presencian bullying pueden ayudar a detenerlo?",
    3  => "¿Has insultado repetidamente a otra persona con la intención de molestarla?",
    4  => "¿Has excluido deliberadamente a alguien de un grupo o actividad?",
    5  => "¿Has compartido mensajes, imágenes o rumores para ridiculizar a otra persona?",
    6  => "¿Has participado en una agresión física contra otra persona?",
    7  => "¿Crees que una broma repetida puede convertirse en bullying aunque quien la haga diga que es divertida?",
    8  => "¿Consideras que el ciberbullying puede causar tanto daño como el bullying presencial?",
    9  => "¿Tu institución realiza actividades para prevenir el bullying?",
    10 => "¿Crees que las normas actuales de tu institución ayudan a prevenir el bullying?",
    11 => "¿Participarías en una actividad para prevenir el bullying y promover el respeto?",
    12 => "¿Sabes qué significa el término bullying?",
    13 => "¿Consideras que el bullying es un problema grave?",
    14 => "¿Has recibido insultos repetidos por parte de otra persona?",
    15 => "¿Has sido objeto de burlas frecuentes por tu apariencia física?",
    16 => "¿Alguna vez te han excluido intencionalmente de un grupo o actividad?",
    17 => "¿Has recibido amenazas de otro estudiante o compañero?",
    18 => "¿Alguna vez te han empujado, golpeado o agredido intencionalmente?",
    19 => "¿Han difundido rumores falsos sobre ti?",
    20 => "¿Has recibido mensajes ofensivos a través de redes sociales o aplicaciones?",
    21 => "¿Alguna vez han compartido contenido sobre ti en internet sin tu permiso para ridiculizarte?",
    22 => "¿Has sentido miedo de asistir a clases debido al trato de otras personas?",
    23 => "¿El trato de otras personas ha afectado tu concentración o rendimiento académico?",
    24 => "¿Has dejado de participar en alguna actividad por temor a las burlas?",
    25 => "¿Sentiste que recibiste ayuda después de informar sobre una situación de bullying?",
    26 => "¿Conoces a una persona adulta de confianza a quien acudir si ocurre bullying?",
    27 => "¿Sabes cómo denunciar de manera segura un caso de bullying en tu institución?",
    28 => "¿Has presenciado personalmente una situación de bullying?",
    29 => "¿Has defendido o apoyado a alguien que estaba sufriendo bullying?",
];

$errorMsg = "";
$exitoMsg = "";
$respuestas = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $totalSi = 0;

    foreach ($preguntas as $num => $texto) {
        $valor = trim(filter_input(INPUT_POST, "p" . $num) ?? "");
        if ($valor !== "Si" && $valor !== "No") {
            $errorMsg = "Por favor responde todas las preguntas con Sí o No.";
            break;
        }
        $respuestas["p" . $num] = $valor;
        if ($valor === "Si") $totalSi++;
    }

    if ($errorMsg === "") {
        $stmt = $pdo->prepare("INSERT INTO cuestionario (respuestas_json, total_si) VALUES (:json, :total_si)");
        $stmt->execute([
            "json"     => json_encode($respuestas, JSON_UNESCAPED_UNICODE),
            "total_si" => $totalSi
        ]);
        $exitoMsg = "¡Gracias! Tus 29 respuestas se guardaron correctamente.";
        $respuestas = [];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuestionario | CBTis 49 Safe Place</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <div class="header-brand">
                <img src="../logo-cbtis49.jpeg" alt="Logo CBTis 49" class="logo-cbtis">
                <img src="../logo.jpeg" alt="Logo Dians y Ximena - Contra el acoso" class="logo-img" onerror="this.style.display='none'">
                <div class="logo-texto">
                    <h1>CBTis 49 Safe Place</h1>
                    <p>Tu voz importa. Unidos contra el bullying</p>
                </div>
            </div>
            <span class="header-badge">Encuesta Estudiantil</span>
        </div>
    </header>

    <nav class="site-nav">
        <div class="nav-container">
            <button type="button" class="nav-toggle">Menú ☰</button>
            <div class="nav-links">
                <a href="index2.php">Inicio</a>
                <a href="denuncias.php">Denuncias</a>
                <a href="cuestionario.php" class="activo">Cuestionario</a>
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
                    <h2>Cuestionario sobre el bullying</h2>
                    <p>Conoce y comparte tus experiencias acerca del bullying dentro y fuera de la institución.</p>
                    <p>Selecciona <strong>Sí</strong> o <strong>No</strong> en cada pregunta.</p>
                </div>
                <div class="hero-imagen-wrap">
                    <img src="../img/apoyo-escolar.jpeg" alt="Estudiantes participando" class="imagen-bienvenida">
                    <p class="imagen-pie">Tus respuestas ayudan a mejorar la convivencia</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>Preguntas de la encuesta</h2>

            <div class="progreso-box">
                <div class="progreso-info">
                    <span>Progreso</span>
                    <span id="progreso-texto">0 de 29 (0%)</span>
                </div>
                <div class="progreso-barra"><div id="progreso-relleno" class="progreso-relleno"></div></div>
            </div>

            <?php if ($errorMsg !== ""): ?>
                <div class="alerta alerta-error"><?php echo htmlspecialchars($errorMsg, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>

            <?php if ($exitoMsg !== ""): ?>
                <div class="alerta alerta-exito"><?php echo htmlspecialchars($exitoMsg, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>

            <form id="form-cuestionario" action="cuestionario.php" method="POST">
                <?php foreach ($preguntas as $num => $texto): ?>
                    <?php $sel = $respuestas["p" . $num] ?? ""; ?>
                    <div class="pregunta">
                        <p><?php echo $num . ". " . htmlspecialchars($texto, ENT_QUOTES, "UTF-8"); ?></p>
                        <div class="opciones-radio">
                            <label><input type="radio" name="p<?php echo $num; ?>" value="Si" <?php if ($sel === "Si") echo "checked"; ?> required> Sí</label>
                            <label><input type="radio" name="p<?php echo $num; ?>" value="No" <?php if ($sel === "No") echo "checked"; ?>> No</label>
                        </div>
                    </div>
                <?php endforeach; ?>

                <button type="submit" style="width: 100%; margin-top: 20px;">Enviar respuestas</button>
            </form>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="../img/logo-cbtis49.jpeg" alt="Logo CBTis 49">
                <span>CBTis 49 Safe Place | Tu voz importa</span>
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
