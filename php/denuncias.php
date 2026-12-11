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
    <title>Denuncias | CBTis 49 Safe Place</title>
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
                    <p>Tu voz importa. Estamos aquí para escucharte</p>
                </div>
            </div>
            <span class="header-badge">Canal de Denuncias</span>
        </div>
    </header>

    <nav class="site-nav">
        <div class="nav-container">
            <button type="button" class="nav-toggle">Menú ☰</button>
            <div class="nav-links">
                <a href="index2.php">Inicio</a>
                <a href="denuncias.php" class="activo">Denuncias</a>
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
                    <h2>Reporta una situación</h2>
                    <p>Si viviste o presenciaste un caso de bullying, acoso o amenazas, puedes reportarlo con confianza.</p>
                    <p>Tu reporte será consultado únicamente por el personal autorizado para atender el caso.</p>
                </div>
                <div class="hero-imagen-wrap">
                    <img src="../img/prevencion-bullying.jpeg" alt="Protección contra el bullying" class="imagen-bienvenida">
                    <p class="imagen-pie">Espacio confidencial del CBTis 49</p>
                </div>
            </div>
        </section>

        <section class="card">
            <h2>¿Cómo deseas continuar?</h2>
            <div class="grid-3">
                <article class="imagen-card">
                    <img src="../img/apoyo-escolar.jpeg" alt="Cuestionario escolar">
                    <div class="imagen-card-body">
                        <h3>Responder cuestionario</h3>
                        <p>Encuesta de 29 preguntas para identificar situaciones de bullying.</p>
                        <div style="margin-top: 12px;">
                            <a href="cuestionario.php" class="boton">Ir al cuestionario</a>
                        </div>
                    </div>
                </article>
                <article class="imagen-card">
                    <img src="../img/orientacion-apoyo.jpeg" alt="Formulario de denuncia">
                    <div class="imagen-card-body">
                        <h3>Enviar reporte escrito</h3>
                        <p>Describe directamente lo sucedido en el formulario principal.</p>
                        <div style="margin-top: 12px;">
                            <a href="index2.php#form-denuncia-seccion" class="boton-secundario">Escribir denuncia</a>
                        </div>
                    </div>
                </article>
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
