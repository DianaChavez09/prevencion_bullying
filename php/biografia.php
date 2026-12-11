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
    <title>Sobre nosotros | CBTis 49 Safe Place</title>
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
                    <p>Un espacio para escuchar, apoyar y actuar</p>
                </div>
            </div>
            <span class="header-badge">Nuestra Historia</span>
        </div>
    </header>

    <nav class="site-nav">
        <div class="nav-container">
            <button type="button" class="nav-toggle">Menú ☰</button>
            <div class="nav-links">
                <a href="index2.php">Inicio</a>
                <a href="denuncias.php">Denuncias</a>
                <a href="cuestionario.php">Cuestionario</a>
                <a href="biografia.php" class="activo">Sobre nosotros</a>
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
            <h2>¿Quiénes somos?</h2>
            <p>CBTis 49 Safe Place es una iniciativa creada para que los estudiantes cuenten con un medio seguro para reportar situaciones de bullying, acoso y amenazas.</p>

            <div class="foto-bio-wrap">
                <img src="../img/logo.jpeg" alt="Logo del proyecto" class="foto-bio" onerror="this.onerror=null; this.src='logo-cbtis49.jpg';">
                <div>
                    <h3>¿Por qué nace este proyecto?</h3>
                    <p>Muchos alumnos no hablan por miedo o porque no saben a quién acudir. Aquí pueden comunicarlo de manera sencilla y respetuosa.</p>
                </div>
            </div>

            <h2>Nuestros valores</h2>
            <div class="grid-3">
                <article class="info-box">
                    <h3>Respeto</h3>
                    <p>Reconocer la dignidad y los derechos de cada persona.</p>
                </article>
                <article class="info-box">
                    <h3>Empatía</h3>
                    <p>Escuchar y comprender las experiencias de los demás.</p>
                </article>
                <article class="info-box">
                    <h3>Responsabilidad</h3>
                    <p>Tomar en serio los reportes y darles seguimiento.</p>
                </article>
            </div>

            <div style="margin-top: 20px;">
                <a href="denuncias.php" class="boton">Ir al espacio de denuncias</a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-brand">
                <img src="../img/logo-cbtis49.jpg" alt="Logo CBTis 49">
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
