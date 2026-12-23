<?php
include 'connectionBd.php';


?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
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
                <button type="button" id="btn-eliminar" class="btn_crud">Mi Perfil</button>
            </div>
    </div>

</section>
    
<section class="login">
    
                <div class="bienvenida-modulos">
                    <div>
                        <h2>Bienvenido</h2>
                        <h2>Luis Alejandro</h2>
                    <!--En este aparte debe ir el nombre del usuario que está en la sesión, posteriormente se agregará la funcionalidad-->
                </div>

                <h2 class="modulos-modulos">Módulos</h2>

            </div>

            <div class="contenedor-modulos">
                <nav class="contenedor-botones">
                    <a href="#proyectos" class="btn-naranja">Proyectos</a>
                    <a href="#mortalidad" class="btn-naranja">Mortalidad</a>

                    <a href="index.php" class="btn-naranja">Clientes</a>
                    <a href="#proveedores" class="btn-naranja">Proveedores</a>

                    <a href="#gastos" class="btn-naranja">Gastos</a>
                    <a href="#ventas" class="btn-naranja">Ventas</a>

                    <a href="#inventario" class="btn-naranja">Inventario</a>
                    <a href="productos.php" class="btn-naranja">Productos</a>

                    <a href="#reportes" class="btn-naranja">Reportes</a>
                    <a href="#vacunas" class="btn-naranja">Vacunas</a>
                </nav>

                <div class="contenedor-volver">
                    <a href="javascript:history.back()" class="btn-volver">
                        <svg class="icono-flecha" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                        Volver atrás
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