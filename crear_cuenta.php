<?php

    include 'connectionBd.php';

    // 1. Validar primero si las claves existen en el $_POST para evitar el Warning
    $correo_usuario = isset($_POST["correo"]) ? $_POST["correo"] : '';
    $password_original = isset($_POST["contrasena-usuario"]) ? $_POST["contrasena-usuario"] : '';
    $password_confirmar = isset($_POST["confirmacion-contrasena"]) ? $_POST["confirmacion-contrasena"] : '';

    // 2. Validación: Verificar que se hayan aceptado los términos y condiciones
    if (!isset($_POST["terminos"])) {
        echo "<script>
                alert('Error: Debes aceptar los términos y condiciones para registrarte.');
                window.history.back();
              </script>";
        exit;
    }

    // 3. Validación: Verificar que los campos no estén vacíos
    if (empty($correo_usuario) || empty($password_original) || empty($password_confirmar)) {
        echo "<script>
                alert('Error: Todos los campos son obligatorios.');
                window.history.back();
              </script>";
        exit;
    }

    // 4. Validación: Verificar que las contraseñas coincidan
    if ($password_original !== $password_confirmar) {
        echo "<script>
                alert('Error: Las contraseñas no coinciden. Por favor, inténtalo de nuevo.');
                window.history.back();
              </script>";
        exit;
    }

    // 5. Encriptar la contraseña de manera segura
    $password_hashed = password_hash($password_original, PASSWORD_DEFAULT);

    // 6. Preparar la consulta SQL de inserción
    $sql = "INSERT INTO usuario (correo_usuario, password) VALUES (?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // 7. Vincular los parámetros y ejecutar la consulta
        $stmt->bind_param("ss", $correo_usuario, $password_hashed);
        
        if ($stmt->execute()) {
            echo "<script>
                    alert('¡Registro exitoso! Ya puedes iniciar sesión.');
                    window.location.href = 'login.php';
                  </script>";
            exit;
        } else {
            echo "<script>
                    alert('Error al registrar el usuario: " . addslashes($stmt->error) . "');
                    window.history.back();
                  </script>";
            exit;
        }

        $stmt->close();
    } else {
        echo "Error en la preparación de la consulta: " . $conn->error;
    }

    $conn->close();

?>