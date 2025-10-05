<?php
//Importamos funciones comunes
require 'includes/functions.php';

//contacto.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Contáctanos </title>
  <link rel="stylesheet" href="assets/css/Diseño_Contacto.css">
</head>
<body>

  <header class="encabezado">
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
      <a href="blog.php"><button>Blog</button></a>
      <a href="login.php"><button>Cerrar Sesión</button></a>
    </nav>
  </header>
 
<?php if (isset($_GET['ok'])): ?>
  <p style="background:#e6ffef; color:#056a2f; padding:12px; border-radius:8px; text-align:center;">
    ✅ Gracias por su comentario. ¡Nos pondremos en contacto!
  </p>
<?php elseif (isset($_GET['error'])): ?>
  <p style="background:#ffecec; color:#8a1c1c; padding:12px; border-radius:8px; text-align:center;">
    ⚠️ Por favor complete todos los campos.
  </p>
<?php endif; ?>


  <main>
    <section class="contacto">
      <h2>Contáctanos</h2>
      <p>¿Tienes dudas? ¡Estamos para ayudarte!</p>

      <div class="contenedor-contacto">
        <form class="formulario" method="POST" action="includes/guarda_contacto.php">
          <input type="text" name="nombre" placeholder="Nombre.." required>
          <input type="email" name="correo" placeholder="Correo Electrónico.." required>
          <input type="text" name="asunto" placeholder="Asunto.." required>
          <textarea name="mensaje" placeholder="Texto" rows="6" required></textarea>
        <button type="submit">Enviar Mensaje</button>
        </form>

        <div class="info-contacto">
          <p><img src="img/Ubi.png" alt="Ubicación" class="icono-img"> Dirección</p>
          <p><img src="img/Telefono.jpg" alt="Teléfono" class="icono-img"> 312 4071239</p>
          <p><img src="img/reloj.jpg" alt="Horario" class="icono-img"> Horario de Oficina</p>

          <div class="redes">
            <div class="red">
              <img src="img/face.jpg" alt="Facebook">
              <span>DocuInventSolutions_</span>
            </div>
            <div class="red">
              <img src="img/X.jpg" alt="Twitter">
              <span>DocuInvent Solutions</span>
            </div>
            <div class="red">
              <img src="img/ig.jpg" alt="Instagram">
              <span>DocuInventSolutions_</span>
            </div>
          </div>

          <p class="correo">
            <img src="img/correo.jpg" alt="Correo" class="icono-img">
            <a href="mailto:DocuInventSolutions@gmail.com">DocuInventSolutions@gmail.com</a>
          </p>
        </div>
      </div>
    </section>
  </main>
  
</body>
<script>
  document.querySelector('.mensj-button').addEventListener('click', () => {
    alert("Mensaje enviado.");
  });
</script>
</html>

