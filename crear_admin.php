<?php

    require_once "connectionBd.php";

    $correo_usuario = "computerscience2003@hotmail.com";
    $password = password_hash("Betualejo2019", PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuario (correo_usuario,password) VALUES (?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("ss",$correo_usuario, $password);

    $resultado = $stmt->execute();
    if($resultado){
        echo "Aministrador creado";
    }else{
        echo "ERROR:" . $conn->error;
    }



?>