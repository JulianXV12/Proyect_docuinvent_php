<?php
//Iniciar sesión
 session_start();

// Verificar si el usuario ha iniciado sesión, si no, redirigir al login
if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}
 
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Planes y Tarifas</title>
  <link rel="stylesheet" href="assets/css/Diseño_Precios.css">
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
      <a href="servicios.php"><button>Servicios</button></a>
      <a href="blog.php"><button>Blog</button></a>
      <a href="contacto.php"><button>Contacto</button></a>
      <a href="login.php"><button>Cerrar Sesión</button></a>
    </nav>
  </header>

  <main class="contenedor-precios">
    <h2>Planes y Tarifas</h2>
      <div class="planes">
        <form method="POST" action="includes/guarda_plan.php" class="plan-form">
          <div class="plan">
            <h3>Básico</h3>
            <p class="precio">$10/mes</p>
            <ul>
              <li>Gestión de inventarios</li>
              <li>Soporte básico</li>
              <li>1 Usuario</li>
            </ul>
            <button type="submit" name="plan" value="Básico" class="empe-button">Elegir Plan</button>
          </div>
        </form>

        <form method="POST" action="includes/guarda_plan.php" class="plan-form">
          <div class="plan destacado">
            <h3>Profesional</h3>
            <p class="precio">$30/mes</p>
            <ul>
              <li>Todo lo del Básico</li>
              <li>Soporte prioritario</li>
              <li>5 Usuarios</li>
            </ul>
            <button type="submit" name="plan" value="Profesional" class="empe-button">Elegir Plan</button>
          </div>
        </form>

        <form method="POST" action="includes/guarda_plan.php" class="plan-form">
          <div class="plan">
            <h3>Empresarial</h3>
            <p class="precio">$50/mes</p>
            <ul>
              <li>Todo lo del Profesional</li>
              <li>Soporte dedicado</li>
              <li>Usuarios ilimitados</li>
            </ul>
            <button type="submit" name="plan" value="Empresarial" class="empe-button">Elegir Plan</button>
          </div>
        </form>
      </div>

  </main>
</body>
</html>
 