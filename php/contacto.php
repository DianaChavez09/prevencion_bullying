<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | CBTis 49 Safe Place</title>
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
                    <p>No tienes que enfrentar todo a solas</p>
                </div>
            </div>
            <span class="header-badge">Red de Apoyo</span>
        </div>
    </header>

    <nav class="site-nav">
        <div class="nav-container">
            <button type="button" class="nav-toggle">Menú ☰</button>
            <div class="nav-links">
                <a href="index2.php">Inicio</a>
                <a href="denuncias.php">Denuncias</a>
                <a href="cuestionario.php">Cuestionario</a>
                <a href="biografia.php">Sobre nosotros</a>
                <a href="contacto.php" class="activo">Contacto</a>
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
                    <h2>¿Necesitas ayuda?</h2>
                    <p>Si estás pasando por una situación difícil en la escuela, busca apoyo con orientación educativa o con los directivos del plantel.</p>
                    <div class="hero-actions">
                        <a href="denuncias.php" class="boton">Reportar una situación</a>
                    </div>
                </div>
                <div class="hero-imagen-wrap">
                    <img src="../img/orientacion-apoyo.jpeg" alt="Orientación educativa escuchando" class="imagen-bienvenida">
                    <p class="imagen-pie">Siempre hay alguien dispuesto a escucharte</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>¿A quién puedes acudir?</h2>
            <div class="grid-3">
                <article class="info-box">
                    <h3>Orientación educativa</h3>
                    <p>Para hablar sobre problemas escolares, convivencia y bienestar.</p>
                </article>
                <article class="info-box">
                    <h3>Directivos del plantel</h3>
                    <p>Para atender situaciones que requieran seguimiento formal.</p>
                </article>
                <article class="info-box">
                    <h3>Un adulto de confianza</h3>
                    <p>Docentes, tutores o familiares que puedan acompañarte.</p>
                </article>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="logo-cbtis49.jpeg" alt="Logo CBTis 49">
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
