
<?php
include 'connectionBd.php';

// Inicializamos todas las variables en vacío
$id_producto = ""; $categoria = ""; $fecha_registro = ""; $nombre = ""; $precio = ""; $stock = ""; 
$descripcion = ""; 

// Solo si el usuario ejecutó una consulta, llenamos las variables con datos reales
if (isset($_GET['consultar_id']) && !empty($_GET['consultar_id'])) {
    $id_buscar = $_GET['consultar_id'];
    
    // Aquí usamos el nombre real de la columna (por ejemplo, id_cliente)
    $resultado = $conn->query("SELECT * FROM productos WHERE id_producto = $id_buscar");
    
    if ($resultado && $resultado->num_rows > 0) {
        $productos = $resultado->fetch_assoc();
        
        // Guardamos los datos de la fila en las variables independientes
        $id_producto = $productos['id_producto']; 
        $categoria = $productos['categoria'];
        $fecha_registro = $productos['fecha_registro'];
        $nombre = $productos['nombre'];
        $precio = $productos['precio'];
        $stock = $productos['stock'];
        $descripcion = $productos['descripcion'];
        
            

    } else {
        echo "<script>alert('Producto no encontrado');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet"   href="./CSS/styles.css">
    <link rel="stylesheet"   href="./CSS/all.min.css">
    <link rel="stylesheet"   href="./CSS/producto.css">
    

</head>

<body>

<header>
  <a href="#cerrar_sesion">Cerrar Sesión <i class="fa-solid fa-right-from-bracket fa-xl" style="color: rgb(207, 61, 25);"></i></a>
  
</header>

<main>

<section class="logo-section">

    <div class="clientes">
        <h2>Productos</h2>      
    </div>
    
    <div class="logo">    
            <div class="img">
                <img src="./Imagenes/logo.png"  alt="imagen logo">
            </div>
            <div class="div-btn">
                <button type="button" id="btn-consultar" class="btn_crud">Consultar</button>
                <button type="button" id="btn-actualizar" class="btn_crud">Actualizar</button>
                <button type="button" id="btn-eliminar" class="btn_crud">Eliminar</button>
            </div>
    </div>

</section>
    
<section class="producto">
    <form action="insertarProducto.php" method="POST" id="formulario-producto" class="formularioProducto">
   <div class="datos">
    <h2 class="encabezado-formulario">Datos Producto</h2>
   </div>
   <div class="id_producto">
    <label for="" class="id">Id Producto</label>
    <input type="number" name="id_producto" id="id-producto" class="input-corto" placeholder="Id-producto" value="<?php echo $id_producto; ?>" readonly>
   </div>
   <div class="categoria">
    <label for="">Categoría</label>   
        <select name="categoria" id="categoria">
            <option value="" disabled selected hidden <?php if($categoria == "") echo "selected"; ?>>Categoría</option>
            <option value="Fresco" <?php if($categoria == "Fresco") echo "selected"; ?>>Fresco</option>
            <option value="Congelado" <?php if($categoria == "Congelado") echo "selected"; ?>>Congelado</option>
        </select>
   </div>
     
   
   <div class="fecha_registro">
    <label for="">Fecha Registro</label>
        <input type="date" name="fecha" id="fecha" class="input-corto" value="<?php echo $fecha_registro; ?>">
   </div>
   <div class="nombres">
    <label for="">Nombre</label>
        <input type="text" name="nombre" class="input-largo" placeholder="Nombre" value="<?php echo $nombre; ?>" required>
   </div>
   
      
   <div class="precio">
    <label for="">Precio</label>
        <input type="number" name="precio" class="input-corto" placeholder="Precio" value="<?php echo $precio; ?>" required>
   </div>

   <div class="stock">
    <label for="">Stock</label>
        <input type="number" name="stock" class="input-corto" placeholder="Stock" value="<?php echo $stock; ?>" required>
   </div>

   <div class="descripcion">
    <label for="">Descripción</label>
        <input type="text" name="descripcion" class="input-producto" placeholder="Descripcion" value="<?php echo $descripcion; ?>" required>
   </div>

   
   
</form>
    <div class="div-btn-form">
        <button type="submit" form="formulario-producto" id="btn-guardar" class="btn_vinotinto">Guardar</button>
        
    </div>

</section>


</main>

<footer>
    <h5>Desarrollado por Luis Alejandro Mendoza Mendoza</h5>
    <h5>Versión: 2.0</h5>
</footer>

<script>
    // CAPTURA EXACTA POR ID ÚNICO 
    const btnConsultar = document.getElementById('btn-consultar'); 
    const btnActualizar = document.getElementById('btn-actualizar'); 
    const btnEliminar = document.getElementById('btn-eliminar'); 
    const formulario = document.getElementById('formulario-producto');
    const inputId = document.getElementById('id-producto'); 
    

    


    // FUNCIÓN CONSULTAR
    btnConsultar.addEventListener('click', () => {
        const idBuscar = prompt("Ingrese el ID del producto que desea consultar:");
        if (idBuscar) {
            window.location.href = `productos.php?consultar_id=${idBuscar}`;
        }
    });

    // FUNCIÓN ACTUALIZAR
    btnActualizar.addEventListener('click', () => {
        // Validamos que el input ya tenga un ID cargado mediante la consulta
        if (inputId.value === "") {
            alert("Primero debe consultar un producto para poder actualizarlo.");
            return;
        }
        formulario.action = "actualizarProducto.php";
        formulario.submit(); 
    });

    // FUNCIÓN ELIMINAR
    btnEliminar.addEventListener('click', () => {
        if (inputId.value === "") {
            alert("Primero debe consultar un producto para conocer su ID y poder eliminarlo.");
            return;
        }
        
        if (confirm(`¿Está seguro de que desea eliminar el producto con ID ${inputId.value}?`)) {
            window.location.href = `deleteProducto.php?id_producto=${inputId.value}`;
        }
    });
</script>

</body>

</html>