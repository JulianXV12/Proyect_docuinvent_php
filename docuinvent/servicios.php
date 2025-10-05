<?php
// Importamos funciones comunes
require 'includes/functions.php';
 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Servicios</title>
  <link rel="stylesheet" href="assets/css/Diseño_Servicios.css">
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
      <a href="dashboard.php"><button>Inicio</button></a>
      <a href="precios.php"><button>Precios</button></a>
      <a href="blog.php"><button>Blog</button></a>
      <a href="contacto.php"><button>Contacto</button></a>
      <a href="login.php"><button>Cerrar Sesión</button></a>
    </nav>
  </header>

  <main class="contenedor-servicios">
    <section class="fila-servicio">
      <div class="titulo-servicio">Gestión Documental</div>
      <div class="descripcion-servicio">Organiza y accede a tus documentos de forma eficiente.</div>
    </section>
    <section class="fila-servicio">
      <div class="titulo-servicio">Gestión de Inventario</div>
      <div class="descripcion-servicio">Optimiza la gestión de tu inventario.</div>
    </section>
    <section class="fila-servicio">
      <div class="titulo-servicio">Integración y Personalización</div>
      <div class="descripcion-servicio">Integra con otros sistemas y personaliza tus flujos.</div>
    </section>

    <section class="casos-estudio">
      <h3>Casos de estudio:</h3>
      <div class="estudio">Empresa X: “Descripción del caso de éxito”</div>
    </section>
  </main>
</body>
</html>
 