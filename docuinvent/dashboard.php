<?php
// Incluir funciones comunes y configuración de BD
require 'includes/functions.php';
require 'includes/config.php';

// Si no hay usuario en sesión, volver al login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

  if (isset($_GET['plan'])): ?>
  <p style="background:#e6ffef; color:#056a2f; padding:12px; border-radius:8px;">
    <?php
      $plan = htmlspecialchars($_GET['plan']);
      echo "✅ Gracias por adquirir el plan $plan";
    ?>
  </p>
<?php endif;
?> 
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Panel - DocuInvent</title>
  <link rel="stylesheet" href="assets/css/Diseño_Panel_Principal.css">
</head>

<body>
  <header class="top-bar"> 
    <div class="header-content">
      <img src="img/DocuInvent_Solutions.jpg" alt="Logo" class="logo">
      <div class="iconos">
          <button class="icono">❓</button>
          <button class="icono">👤</button>
      </div>
    </div>
    <nav class="nav-bar">
      <a href="servicios.php"><button>Servicios</button></a>
      <a href="precios.php"><button>Precios</button></a>
      <a href="blog.php"><button>Blog</button></a>
      <a href="contacto.php"><button>Contacto</button></a>
      <a href="login.php"><button>Cerrar Sesión</button></a>
    </nav>
  </header>

  <?php if (isset($_GET['demo']) && $_GET['demo'] === 'ok'): ?>
  <p style="background:#e6ffef; color:#056a2f; padding:12px; border-radius:8px; text-align:center;">
    ✅ Tu demo fue solicitada con éxito. ¡Nos pondremos en contacto!
  </p>
<?php endif; ?>

  <main class="main-container">
    <h1>Bienvenido, <?=htmlspecialchars($_SESSION['user_name'] ?? 'Usuario')?> 👋</h1>
    <!-- Resto del contenido del panel (usa tu HTML) -->

    <div class="banner">
      <img src="img/Inicio_archivo.jpg" alt="Imagen ilustrativa">
    </div>

    <form method="POST" action="includes/guarda_demo.php">
  <button type="submit" class="demo-button" name="solicitar_demo">
    Solicitar una Demo
  </button>
</form>
  </main>

  <section class="beneficios">
  <h2>Beneficios de DocuInvent Solutions</h2>
  <div class="cards">
  <div class="card">
    <img src="img/inventario.jpg" alt="Control de Inventarios">
    <h3>📦 Control de Inventarios</h3>
    <p>Administra fácilmente todos tus productos, entradas y salidas en tiempo real.</p>
  </div>

  <div class="card">
    <img src="img/cloud.jpg" alt="Acceso desde cualquier lugar">
    <h3>☁️ Acceso desde cualquier lugar</h3>
    <p>Disponible 24/7 en la nube, sin necesidad de instalaciones complicadas.</p>
  </div>

  <div class="card">
    <img src="img/seguridad.jpg" alt="Seguridad">
    <h3>🔒 Seguridad</h3>
    <p>Protección de datos con encriptación y respaldos automáticos.</p>
  </div>

  <div class="card">
    <img src="img/empresas.jpg" alt="Instituciones y Empresas">
    <h3>🏫 Instituciones y Empresas</h3>
    <p>Diseñado tanto para colegios, universidades y empresas.</p>
  </div>
</div>
</section>

</body>
</html>
  