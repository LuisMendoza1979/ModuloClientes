<?php
include 'connectionBd.php';

// 1. Validar que la petición venga por POST (cuando el usuario presiona el botón del formulario)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 2. Capturar variables de manera segura evitando los "Undefined array key"
    $id_producto         = $_POST['id-producto'] ?? '';
    $categoria                  = $_POST['categoria'] ?? '';
    $fecha_registro  = !empty($_POST['fecha']) ? $_POST['fecha'] : null;
    $nombre= $_POST['nombre'] ?? '';
    $precio               = $_POST['precio'] ?? '';
    $stock              = $_POST['stock'] ?? '';
    $descripcion            = $_POST['descripcion'] ?? '';
    

    
    // 3. Consulta con marcadores de posición (?)
    $sql = "INSERT INTO productos (
                categoria, fecha_registro, nombre, precio, stock,
                descripcion
            ) VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        // 4. Vincular variables con bind_param (12 's' para cadenas y 1 'i' para entero)
        $stmt->bind_param(
            "sssdis",
            $categoria, $fecha_registro, $nombre, $precio, $stock,
            $descripcion
        );

        // 5. Ejecutar LA CONSULTA UNA SOLA VEZ dentro del condicional
        if ($stmt->execute()) {
            echo " <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Acción exitosa!',
            text: 'Producto creado con éxito',
            icon: 'success',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#28a745', // Verde opcional para denotar éxito
            allowOutsideClick: false // Evita que se cierre la alerta al hacer clic fuera
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'productos.php';
            }
        });
    });
</script>";
            exit;
        } else {
            echo "<script>
                    alert('Error al registrar el producto: " . addslashes($stmt->error) . "');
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

