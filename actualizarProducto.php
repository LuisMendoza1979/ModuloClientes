<?php
    // Incluimos la conexión a la base de datos
    include 'connectionBd.php';

    // VERIFICACIÓN: ¿Se presionó el botón "Consultar"?
    if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
        
        $id = $_POST['id'];

        // Consulta de selección protegida
        $sql_select = "SELECT * FROM productos WHERE id_producto = ?";
        $stmt_select = $conn->prepare($sql_select);
        $stmt_select->bind_param("i", $id);
        $stmt_select->execute();
        $resultado = $stmt_select->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            $productos = $resultado->fetch_assoc();
            header('Content-Type: application/json');
            echo json_encode($productos);
        } else {
            header('Content-Type: application/json');
            echo json_encode(["error" => "Producto no encontrado"]);
        }
        
        $stmt_select->close();
        exit;
    } 
    
    // CASO CONTRARIO: Procesamos la Actualización
    else {

        // Recibimos los datos y manejamos nulos para la fecha 
        $id                   = $_POST['id_producto'] ?? ''; 
        $categoria         = $_POST['categoria'] ?? '';
        $fecha_registro = !empty($_POST['fecha']) ? $_POST['fecha'] : null;
        $nombre                  = $_POST['nombre'] ?? '';
        $precio  = $_POST['precio'] ?? '';
        $stock= $_POST['stock'] ?? '';
        $descripcion               = $_POST['descripcion'] ?? '';
        

        // Consulta con marcadores de posición ?
        $sql = "UPDATE productos SET 
                    categoria = ?,
                    fecha_registro = ?,
                    nombre = ?,
                    precio = ?,
                    stock = ?,
                    descripcion = ?
            
                WHERE id_producto = ?";

        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // 6 variables: 4 's' para cadenas/fecha y 1 'd' (precio) y 1 'i' (stock) -> "sssdis"
            $stmt->bind_param(
                "sssdisi",
                $categoria, $fecha_registro, $nombre, $precio, $stock,
                $descripcion, $id
            );

            // Ejecutamos y mostramos el alert si la actualización fue exitosa
            if ($stmt->execute()) {
                echo " <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Acción exitosa!',
            text: 'Producto actualizado con éxito',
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
                        alert('Error al actualizar el producto: " . addslashes($stmt->error) . "');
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
    }
?>