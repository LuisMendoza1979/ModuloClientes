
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
  <a href="#cerrar_sesion">Iniciar Sesión <i class="fa-solid fa-user fa-xl"  style="color: rgb(207, 61, 25);"></i></a>  
</header>

<main>

<section class="logo-section">    
    <div class="logo">    
            <div class="img">
                <img src="./Imagenes/logo.png"  alt="imagen logo">
            </div>        
    </div>

</section>
    
<section class="registro">
    <form action="crear_cuenta.php" method="POST" id="formulario-registro" class="formulario-registro">
        
        <div class="wrap-encabezado-registro">
            <h2 class="encabezado-formulario">Registrarse</h2>
        </div>

        <div class="datos-registro" id="registro1">
            <label for="">Correo Electrónico</label>
            <input type="email" name="correo" class="input-largo" placeholder="Correo Electrónico" value="" required>
            
        </div>

        <div class="datos-registro" id="registro2">
            <label for="">Contraseña</label>
            <input type="password" id="contrasena-usuario" name="contrasena-usuario" class="input-largo" placeholder="Contraseña" value="" required>
            <i id="ver-contrasena-usuario" class="fa-solid fa-eye" style="color: rgb(108, 106, 106);"></i>
            
        </div>

        <div class="datos-registro" id="registro3">
            <label for="">Confirmar Contraseña</label>
            <input type="password" id="contrasena-usuario2" name="confirmacion-contrasena" class="input-largo" placeholder="Confirmar Contraseña" value="" required>
            <i id="ver-contrasena-usuario2" class="fa-solid fa-eye" style="color: rgb(108, 106, 106);"></i>
            
        </div>
       

        <label for="tyc" class="terminos-condiciones">
            <input type="checkbox" name="terminos" id="tyc" class="terminos"> Acepto los T & C y el tratamiento de mis datos personales por Pollos Chomi
            
        </label>
        
    </form>

        <div class="btn-guardar">
            <button type="submit" form="formulario-registro" id="btn-registro" class="btn_vinotinto">Guardar</button>
        </div>

</section>


</main>

<footer>
    <h5>Desarrollado por Luis Alejandro Mendoza Mendoza</h5>
    <h5>Versión: 2.0</h5>
</footer>

<script>
    const contrasena = document.getElementById("contrasena-usuario");
    const contrasena2 = document.getElementById("contrasena-usuario2");
    const icono = document.getElementById("ver-contrasena-usuario");
    const icono2 = document.getElementById("ver-contrasena-usuario2");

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

    icono2.addEventListener("click", e =>{
        if(contrasena2.type === "password"){
                contrasena2.type = "text";
                icono2.classList.remove("fa-eye");
                icono2.classList.add("fa-eye-low-vision");
            }else{
            contrasena2.type = "password"; 
            icono2.classList.remove("fa-eye-low-vision");
                icono2.classList.add("fa-eye");
            }
    })
</script>

</body>



</html>