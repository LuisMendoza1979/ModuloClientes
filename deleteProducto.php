<?php
    // Incluimos la conexión a la base de datos
    include 'connectionBd.php';

    // 1. Validar que el ID exista en la URL mediante $_GET y que no esté vacío
    if (isset($_GET['id_producto']) && !empty($_GET['id_producto'])) {
        
        $id = $_GET['id_producto'];

        // 2. Definir la consulta con marcador de posición ?
        $sql = "DELETE FROM productos WHERE id_producto = ?";

        // 3. Preparar la consulta
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // 4. Vincular el parámetro ('i' indica que el ID es un número entero)
            $stmt->bind_param("i", $id);

            // 5. Ejecutar la eliminación y mostrar la alerta correspondiente
            if ($stmt->execute()) {
                echo 
   " <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Acción exitosa!',
            text: 'Producto eliminado con éxito',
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
                        alert('Error al eliminar el producto: " . addslashes($stmt->error) . "');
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

    } else {
        // Si se intenta acceder al archivo sin pasar un ID por la URL
        echo "<script>
                alert('ID de producto no especificado.');
                window.location.href = 'productos.php';
              </script>";
        exit;
    }

    $conn->close();
?>
