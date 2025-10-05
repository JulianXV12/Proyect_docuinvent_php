<?php

//Incluir funciones comunes
require 'includes/functions.php';
//blog.php
 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title> Blog </title>
  <link rel="stylesheet" href="assets/css/Diseño_Blog.css?v=v">
</head>

<body>
  <header class="top-bar">
    <div class="header-content">
      <img src="img/DocuInvent_Solutions.jpg" alt="Logo DocuInvent Solutions" class="logo">
        <div class="iconos">
      <button class="icono">❓</button>
      <button class="icono">👤</button>
    </div>
 </div>
  <nav class="nav-bar">
      <a href="dashboard.php"><button>Inicio</button></a>
      <a href="servicios.php"><button>Servicios</button></a>
      <a href="precios.php"><button>Precios</button></a>
      <a href="contacto.php"><button>Contacto</button></a>
      <a href="login.php"><button>Cerrar Sesión</button></a>
    </nav>
     </header>

    
  <div class="titulo">
    <h2>Blog de DocuInvent Solutions</h2>
    <p>Novedades y tips para mejorar tu gestión documental</p>
  </div>

  <div class="cards-container">
    <div class="card">
      <h3>5 Tips para una Gestión Documental Eficiente</h3>
      <img src="img/ilustrativa_2.jpg" alt="Tips Gestión Documental" />
      <p>Optimiza tu tiempo con una clasificación clara, uso de metadatos y respaldo seguro. ¡Empieza a aplicar estos consejos desde hoy!</p>
    </div>

    <div class="card">
      <h3>Lo Nuevo en Herramientas de Gestión Documental 2025</h3>
      <img src="img/ilustrativa_3.jpg" alt="Herramientas Gestión Documental" />
      <p>Descubre las últimas actualizaciones en plataformas que integran IA y automatización para el manejo de archivos. ¡Lo que se viene está brutal!</p>
    </div>
  </div>

  <div class="cta">
    <button>Ver mas</button>
  </div>

</body>
</html>
 