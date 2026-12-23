<?php
include 'connectionBd.php';


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="stylesheet"   href="./CSS/styles.css">
    <link rel="stylesheet"   href="./CSS/all.min.css">
    

</head>

<body>

<header>
  <a href="#cerrar_sesion">Cerrar Sesión <i class="fa-solid fa-right-from-bracket fa-xl" style="color: rgb(207, 61, 25);"></i></a>  
</header>

<main>

<section class="logo-section">

    
    
    <div class="logo">    
            <div class="img">
                <img src="./Imagenes/logo.png"  alt="imagen logo">
            </div>
            <div class="div-btn">
                <button id="btn-cerrar-sesion" class="btn_vinotinto">Cerrar Sesión</button>
            </div>
    </div>

</section>
    
<section class="login">
    
    <div class="clientes">
        <h2>Bienvenido Luis Alejandro</h2>      
    </div>

    <div class="modulos">
    <div>
        <a href="#modulo-tienda" class="modulo-tienda">
            <div class="grafico-tienda"></div>
            <span class="texto-tienda">Tienda</span>
        </a>
    </div>

    <div>
        <a href="modulos.php" class="modulo-tienda">
            <div class="grafico-tienda"></div>
            <span class="texto-tienda">Módulos</span>
        </a>
    </div>
    </div>

<div class="modulos">
    <div>
        <a href="#modulo-tienda" class="modulo-tienda">
            <div class="grafico-tienda"></div>
            <span class="texto-tienda">Configuración</span>
        </a>
    </div>

    <div>
        <a href="#modulo-tienda" class="modulo-tienda">
            <div class="grafico-tienda"></div>
            <span class="texto-tienda">Estadísticas</span>
        </a>
    </div>
</div>

                

</section>


</main>

<footer>
    <h5>Desarrollado por Luis Alejandro Mendoza Mendoza</h5>
    <h5>Versión: 2.0</h5>
</footer>

</body>

</html>