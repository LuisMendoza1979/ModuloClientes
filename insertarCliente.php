<?php
include 'connectionBd.php';

// 1. Validar que la petición venga por POST (cuando el usuario presiona el botón del formulario)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 2. Capturar variables de manera segura evitando los "Undefined array key"
    $tipo_persona         = $_POST['tipoPersona'] ?? '';
    $rut                  = $_POST['rut'] ?? '';
    $tipo_identificacion  = $_POST['tipoIdentificacion'] ?? '';
    $numero_identificacion= $_POST['numeroIdentificacion'] ?? '';
    $genero               = $_POST['genero'] ?? '';
    $nombres              = $_POST['nombres'] ?? '';
    $apellidos            = $_POST['apellidos'] ?? '';
    $razon_social         = $_POST['razonSocial'] ?? '';
    $direccion            = $_POST['direccion'] ?? '';
    $correo               = $_POST['correo'] ?? '';
    $telefono             = $_POST['telefono'] ?? '';

    // Manejo de fecha y edad: si vienen vacíos, se asigna NULL para que MySQL no falle
    $fecha_nacimiento = !empty($_POST['fecha']) ? $_POST['fecha'] : null;
    $edad             = !empty($_POST['edad']) ? (int)$_POST['edad'] : null;

    // 3. Consulta con marcadores de posición (?)
    $sql = "INSERT INTO cliente (
                tipo_persona, rut, tipo_identificacion, numero_identificacion, fecha_nacimiento,
                genero, nombres, apellidos, razon_social, direccion, correo, telefono, edad
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // 4. Vincular variables con bind_param (12 's' para cadenas y 1 'i' para entero)
        $stmt->bind_param(
            "ssssssssssssi",
            $tipo_persona, $rut, $tipo_identificacion, $numero_identificacion, $fecha_nacimiento,
            $genero, $nombres, $apellidos, $razon_social, $direccion, $correo, $telefono, $edad
        );

        // 5. Ejecutar LA CONSULTA UNA SOLA VEZ dentro del condicional
        if ($stmt->execute()) {
            echo " <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Acción exitosa!',
            text: 'Cliente creado con éxito',
            icon: 'success',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#28a745', // Verde opcional para denotar éxito
            allowOutsideClick: false // Evita que se cierre la alerta al hacer clic fuera
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'index.php';
            }
        });
    });
</script>";
            exit;
        } else {
            echo "<script>
                    alert('Error al registrar el cliente: " . addslashes($stmt->error) . "');
                    window.history.back();
                  </script>";
            exit;
        }

        $stmt->close();
    } else {
        echo "<script>
                alert('Error al preparar la consulta: " . addslashes($conn->error) . "');
                window.history.back();
              </script>";
        exit;
    }

    $conn->close();

} else {
    // 6. Si se accede a insertarCliente.php vía GET (por URL o por la redirección del alert),
    // se detiene la ejecución del PHP de inserción y se renderiza el HTML del formulario.
}
?>

