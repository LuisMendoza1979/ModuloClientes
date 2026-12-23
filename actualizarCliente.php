<?php
    // Incluimos la conexión a la base de datos
    include 'connectionBd.php';

    // VERIFICACIÓN: ¿Se presionó el botón "Consultar"?
    if (isset($_POST['accion']) && $_POST['accion'] == 'consultar') {
        
        $id = $_POST['id'];

        // Consulta de selección protegida
        $sql_select = "SELECT * FROM cliente WHERE id_cliente = ?";
        $stmt_select = $conn->prepare($sql_select);
        $stmt_select->bind_param("i", $id);
        $stmt_select->execute();
        $resultado = $stmt_select->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            $cliente = $resultado->fetch_assoc();
            header('Content-Type: application/json');
            echo json_encode($cliente);
        } else {
            header('Content-Type: application/json');
            echo json_encode(["error" => "Cliente no encontrado"]);
        }
        
        $stmt_select->close();
        exit;
    } 
    
    // CASO CONTRARIO: Procesamos la Actualización
    else {

        // Recibimos los datos y manejamos nulos para la fecha y la edad
        $id                   = $_POST['id'] ?? ''; 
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

        $fecha_nacimiento = !empty($_POST['fecha']) ? $_POST['fecha'] : null;
        $edad             = !empty($_POST['edad']) ? (int)$_POST['edad'] : null;

        // Consulta con marcadores de posición ?
        $sql = "UPDATE cliente SET 
                    tipo_persona = ?,
                    rut = ?,
                    tipo_identificacion = ?,
                    numero_identificacion = ?,
                    fecha_nacimiento = ?,
                    genero = ?,
                    nombres = ?,
                    apellidos = ?,
                    razon_social = ?,
                    direccion = ?,
                    correo = ?,
                    telefono = ?,
                    edad = ?
                WHERE id_cliente = ?";

        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // 13 variables: 12 's' para cadenas/fecha y 2 'i' (edad e id_cliente) -> "ssssssssssssii"
            $stmt->bind_param(
                "ssssssssssssii",
                $tipo_persona, $rut, $tipo_identificacion, $numero_identificacion, $fecha_nacimiento,
                $genero, $nombres, $apellidos, $razon_social, $direccion, $correo, $telefono, 
                $edad, $id
            );

            // Ejecutamos y mostramos el alert si la actualización fue exitosa
            if ($stmt->execute()) {
                echo " <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: '¡Acción exitosa!',
            text: 'Cliente actualizado con éxito',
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
                        alert('Error al actualizar el cliente: " . addslashes($stmt->error) . "');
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