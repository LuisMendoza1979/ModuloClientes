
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
  <a href="registro.php">Registrarse <i class="fa-solid fa-user fa-xl"  style="color: rgb(207, 61, 25);"></i></a>  
</header>

<main>

<section class="logo-section">    
    <div class="logo">    
            <div class="img">
                <img src="./Imagenes/logo.png"  alt="imagen logo">
            </div>        
    </div>

</section>
    
<section class="login">
    <form action="sesion.php" method="POST" id="formulario-login" class="formulario-login">
        <div class="wrap-encabezado-login">
            <h2 class="encabezado-formulario">Bienvenido (a)</h2>
        </div>
        <div class="usuario">
            <input type="email" name="correo" id="usuario" class="input-login" placeholder="Correo Electrónico" required>
        </div>
   
        <div class="contrasena">
            <input type="password" name="contrasena" id="contrasena" class="input-login" placeholder="Contraseña" required>
            <i id="ver-contrasena" class="fa-solid fa-eye fa-xl" style="color: rgb(108, 106, 106);"></i>
        </div> 

        <div class="wrap-texto-password">
            <a href=#>¿Olvidaste tu contraseña?</a>
        </div>
    </form>
    
    <div class="div-btn-form-login">

        <button type="submit"  form="formulario-login" id="btn-iniciarSesion" class="btn_login">Iniciar Sesión</button>
        <h3>¿Aún no estás registrado?</h3>
        <button type="submit" form="formulario-login" id="btn-registro" class="btn_login_vinotinto">Registrate Aquí</button>
        
    </div>

</section>


</main>

<footer>
    <h5>Desarrollado por Luis Alejandro Mendoza Mendoza</h5>
    <h5>Versión: 2.0</h5>
</footer>

<script>

    const contrasena = document.getElementById("contrasena");
    const icono = document.getElementById("ver-contrasena");
    const registro = document.getElementById("btn-registro");
    const inicio = document.getElementById("btn-iniciarSesion");

    icono.addEventListener("click", e =>{
        if(contrasena.type === "password"){
            contrasena.type = "text";
            icono.classList.remove("fa-eye");
            icono.classList.add("fa-eye-low-vision");
        }else{
           contrasena.type = "password"; 
           icono.classList.remove("fa-eye-low-vision");
            icono.classList.add("fa-eye");
        }

    })

    registro.addEventListener("click", e=>{
        e.preventDefault(); // Evita comportamientos por defecto extraños (como recargar la página si es un formulario)
        window.location.href = "registro.php";
    })

    
    



</script>

</body>



</html>