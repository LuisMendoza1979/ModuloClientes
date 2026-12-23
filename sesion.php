<?php

    session_start();

    require_once "connectionBd.php";

    $correo_usuario = $_POST["correo"];
    $password = $_POST["contrasena"];

    $sql = "SELECT * FROM usuario WHERE correo_usuario = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s",$correo_usuario);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows ===1){
        $usuario = $result->fetch_assoc();

        if(password_verify($password,$usuario["password"])){
          $_SESSION["usuario_id"]= $usuario["id_usuario"];
          $_SESSION["usuario_nombre"]= $usuario["correo_usuario"];

          header("Location:inicio.php");
          exit;
        }else{
          echo "Contraseña incorrecta";
        }
        }else{
          echo "Usuario no encontrado";
        }    
        ?>