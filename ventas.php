
<?php

require_once 'connectionBd.php';

$sql = "SELECT * FROM productos WHERE stock > 0 ORDER BY nombre";
$resultado = $conn->query($sql);

if ($resultado === false) {
    die("Error en la consulta: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

$productos = $resultado->fetch_all(MYSQLI_ASSOC);

$sql = "SELECT * FROM cliente ORDER BY nombres";
$resultado = $conn->query($sql);

if ($resultado === false) {
    die("Error en la consulta: " . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
}

$cliente = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas</title>
    <link rel="stylesheet" href="./CSS/styles.css">
    <link rel="stylesheet" href="./CSS/all.min.css">
    <link rel="stylesheet" href="./CSS/styleVentas.css">
</head>

<body>

<header>
  <a href="#cerrar_sesion">Cerrar Sesión <i class="fa-solid fa-right-from-bracket fa-xl" style="color: rgb(207, 61, 25);"></i></a>
</header>

<main>

<section class="logo-section">
    <div class="clientes">
        <h2>Ventas</h2>
    </div>
    <div class="logo">
        <div class="img">
            <img src="./Imagenes/logo.png" alt="imagen logo">
        </div>
    </div>
</section>

<section class="flex flex-col">
    <div class="datosVenta">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold" style="color: #811F1F;">Asistente de Registro de Venta</h1>
        </div>

        <div class="contenedor-select">
            <div class="selector">
                <label for="cliente">Clientes</label>
                <select name="cliente" id="cliente">
                    <option value="">Seleccione un cliente</option>
                    <?php foreach ($cliente as $clientes): ?>
                        <option
                            value="<?= htmlspecialchars((string) $clientes["id_cliente"], ENT_QUOTES, 'UTF-8') ?>"
                            data-nombre="<?= htmlspecialchars((string) $clientes["nombres"], ENT_QUOTES, 'UTF-8') ?>"
                            data-apellido="<?= htmlspecialchars((string) $clientes["apellidos"], ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <?= htmlspecialchars(
                                $clientes["id_cliente"] . " - " . $clientes["nombres"] . " - " . $clientes["apellidos"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="selector">
                <label for="producto">Productos</label>
                <select name="producto" id="producto">
                    <option value="">Seleccione un producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option
                            value="<?= htmlspecialchars((string) $producto["id_producto"], ENT_QUOTES, 'UTF-8') ?>"
                            data-nombre="<?= htmlspecialchars((string) $producto["nombre"], ENT_QUOTES, 'UTF-8') ?>"
                            data-precio="<?= htmlspecialchars((string) $producto["precio"], ENT_QUOTES, 'UTF-8') ?>"
                            data-stock="<?= htmlspecialchars((string) $producto["stock"], ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <?= htmlspecialchars(
                                $producto["id_producto"] . " - " . $producto["nombre"],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                            $<?= number_format((float) $producto["precio"], 2) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="cantidad">Cantidad</label>
                <input type="number" id="cantidad" class="form-control" value="1" min="1">
            </div>

            
            <button type="button" onclick="agregarProducto()" class="btn_agregar">
                Agregar Producto
            </button>
           

        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="detalle"></tbody>
        </table>

        <div class="row justify-content-end">
            <div class="col-md-4">
                <label for="descuento">Descuento</label>
                <input
                    type="number"
                    name="descuento"
                    id="descuento"
                    class="form-control"
                    value="0"
                    min="0"
                    step="0.01"
                    oninput="calcularTotal()"
                >

                <h5 class="sub">Subtotal: $<span id="subtotal">0.00</span></h5>
                <h3 class="tot">Total: $<span id="total">0.00</span></h3>
                <div class="btn-div">
                <button type="submit" class="btn_agregar">Registrar Venta</button>
                </div>
            </div>
        </div>
    </div>
</section>

</main>

<footer>
    <h5>Desarrollado por Luis Alejandro Mendoza Mendoza</h5>
    <h5>Versión: 2.0</h5>
</footer>

<script>
let carrito = [];

function agregarProducto() {
    const select = document.getElementById("producto");
    const cantidadInput = document.getElementById("cantidad");

    if (!select.value) {
        alert("Seleccione un producto");
        return;
    }

    const option = select.options[select.selectedIndex];
    const id = parseInt(select.value, 10);
    const nombre = option.dataset.nombre || option.textContent.trim();
    const precio = parseFloat(option.dataset.precio);
    const stock = parseInt(option.dataset.stock, 10);
    const cantidad = parseInt(cantidadInput.value, 10);

    if (Number.isNaN(cantidad) || cantidad <= 0) {
        alert("Cantidad Inválida");
        return;
    }

    if (cantidad > stock) {
        alert("Stock disponible: " + stock);
        return;
    }

    const existente = carrito.find((p) => p.id === id);

    if (existente) {
        if (existente.cantidad + cantidad > stock) {
            alert("No hay suficiente stock");
            return;
        }
        existente.cantidad += cantidad;
    } else {
        carrito.push({
            id,
            nombre,
            precio,
            cantidad,
            stock
        });
    }

    mostrarCarrito();
    calcularTotal();

    select.value = "";
    cantidadInput.value = 1;
}

function mostrarCarrito() {
    const tbody = document.getElementById("detalle");
    tbody.innerHTML = "";

    carrito.forEach((item, index) => {
        const subtotalItem = item.precio * item.cantidad;
        const tr = document.createElement("tr");
        tr.innerHTML = `
            <td>${item.nombre}</td>
            <td>$${item.precio.toFixed(2)}</td>
            <td>${item.cantidad}</td>
            <td>$${subtotalItem.toFixed(2)}</td>
            <td><button type="button" class="btn_quitar" onclick="eliminarItem(${index})">Quitar</button></td>
        `;
        tbody.appendChild(tr);
    });
}

function eliminarItem(index) {
    carrito.splice(index, 1);
    mostrarCarrito();
    calcularTotal();
}

function calcularTotal() {
    const subtotal = carrito.reduce((acc, item) => acc + item.precio * item.cantidad, 0);
    const descuentoInput = document.getElementById("descuento");
    const descuento = Math.max(0, parseFloat(descuentoInput.value) || 0);
    const total = Math.max(0, subtotal - descuento);

    document.getElementById("subtotal").textContent = subtotal.toFixed(2);
    document.getElementById("total").textContent = total.toFixed(2);
}
</script>

</body>
</html>