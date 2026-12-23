document.addEventListener("DOMContentLoaded", () => {
  const TOTAL_STEPS = 4;
  let currentStep = 2; // Inicia en el Paso 2 tal como en la captura (puedes cambiarlo a 1)

  const state = {
    productos: [
      {
        id: 1,
        nombre: "Pollo entero amarillo",
        lote: "Lote 2026-12A — 100 aves",
        unidad: "KG",
        cantidad: 1,
        precio: 14500,
        descuento: 0,
      },
    ],
    servicios: [],
  };

  // Utilidad formato COP
  const formatCOP = (val) =>
    "$" +
    Number(val || 0).toLocaleString("es-CO", { maximumFractionDigits: 0 });

  // Fecha actual por defecto
  const fechaInput = document.getElementById("fechaVenta");
  if (fechaInput) fechaInput.valueAsDate = new Date();

  // Toast helper
  const showToast = (msg) => {
    const toast = document.getElementById("pcToast");
    toast.textContent = msg;
    toast.classList.add("is-visible");
    setTimeout(() => toast.classList.remove("is-visible"), 2600);
  };

  // Cambiar paso
  const goToStep = (step) => {
    if (step < 1 || step > TOTAL_STEPS) return;
    currentStep = step;

    document.querySelectorAll(".pc-step-panel").forEach((panel) => {
      panel.classList.toggle(
        "is-active",
        Number(panel.dataset.panel) === currentStep,
      );
    });

    document.querySelectorAll(".pc-step").forEach((el) => {
      const s = Number(el.dataset.step);
      const circle = el.querySelector(".pc-step-circle");
      el.classList.toggle("is-active", s === currentStep);
      el.classList.toggle("is-completed", s < currentStep);
      circle.textContent = s < currentStep ? "✓" : s;
    });

    document.getElementById("btnPrevStep").style.visibility =
      currentStep === 1 ? "hidden" : "visible";
    document.getElementById("btnNextStep").style.display =
      currentStep === TOTAL_STEPS ? "none" : "inline-flex";
    document.getElementById("btnSubmitVenta").style.display =
      currentStep === TOTAL_STEPS ? "inline-flex" : "none";

    updateTotals();
  };

  // Eventos de navegación
  document
    .getElementById("btnPrevStep")
    .addEventListener("click", () => goToStep(currentStep - 1));
  document
    .getElementById("btnNextStep")
    .addEventListener("click", () => goToStep(currentStep + 1));
  document.querySelectorAll(".pc-step").forEach((el) => {
    el.addEventListener("click", () => goToStep(Number(el.dataset.step)));
  });

  // Regla visual de domicilio urbano
  document.getElementById("tipoEntrega").addEventListener("change", (e) => {
    document.getElementById("pcDomicilioInfo").style.display =
      e.target.value === "DOMICILIO_URBANO" ? "block" : "none";
  });

  // Actualizar precio unitario snapshot al cambiar producto
  const prodSelect = document.getElementById("prodSelect");
  prodSelect.addEventListener("change", () => {
    const opt = prodSelect.selectedOptions[0];
    document.getElementById("prodPrecio").value = opt.dataset.price;
    document.getElementById("prodUnidad").value = opt.dataset.unit;
  });

  // Render de tabla de productos
  const renderProductos = () => {
    const tbody = document.getElementById("pcProductosTbody");
    tbody.innerHTML = state.productos
      .map((item, idx) => {
        const sub = Math.max(0, item.cantidad * item.precio - item.descuento);
        return `
          <tr>
            <td class="pc-text-bold">${item.nombre}</td>
            <td>${item.lote}</td>
            <td><span class="pc-tag-unit">${item.unidad}</span></td>
            <td>${item.cantidad}</td>
            <td>${formatCOP(item.precio)}</td>
            <td class="pc-text-green">${formatCOP(item.descuento)}</td>
            <td class="pc-text-bold">${formatCOP(sub)}</td>
            <td><button type="button" class="pc-btn pc-btn-link-danger" data-del-prod="${idx}">Quitar</button></td>
          </tr>
        `;
      })
      .join("");

    tbody.querySelectorAll("[data-del-prod]").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.productos.splice(Number(btn.dataset.delProd), 1);
        renderProductos();
        updateTotals();
      });
    });
  };

  // Agregar producto
  document.getElementById("btnAddProducto").addEventListener("click", () => {
    const opt = prodSelect.selectedOptions[0];
    const cantidad =
      parseFloat(document.getElementById("prodCantidad").value) || 0;
    const descuento =
      parseFloat(document.getElementById("prodDescuento").value) || 0;
    if (cantidad <= 0) return showToast("La cantidad debe ser mayor a 0.");

    state.productos.push({
      id: Number(opt.value),
      nombre: opt.dataset.name,
      lote: document.getElementById("loteSelect").value,
      unidad: document.getElementById("prodUnidad").value,
      cantidad,
      precio: Number(opt.dataset.price),
      descuento,
    });

    renderProductos();
    updateTotals();
    showToast("Producto agregado al detalle.");
  });

  // Render de tabla de servicios
  const renderServicios = () => {
    const tbody = document.getElementById("pcServiciosTbody");
    tbody.innerHTML = state.servicios
      .map(
        (srv, idx) => `
          <tr>
            <td class="pc-text-bold">${srv.nombre}</td>
            <td>${srv.cantidad}</td>
            <td>${formatCOP(srv.precio)}</td>
            <td class="pc-text-bold">${formatCOP(srv.cantidad * srv.precio)}</td>
            <td><button type="button" class="pc-btn pc-btn-link-danger" data-del-srv="${idx}">Quitar</button></td>
          </tr>
        `,
      )
      .join("");

    tbody.querySelectorAll("[data-del-srv]").forEach((btn) => {
      btn.addEventListener("click", () => {
        state.servicios.splice(Number(btn.dataset.delSrv), 1);
        renderServicios();
        updateTotals();
      });
    });
  };

  // Agregar servicio
  document.getElementById("btnAddServicio").addEventListener("click", () => {
    const opt = document.getElementById("servSelect").selectedOptions[0];
    const cantidad =
      parseInt(document.getElementById("servCantidad").value, 10) || 1;
    state.servicios.push({
      id: Number(opt.value),
      nombre: opt.dataset.name,
      cantidad,
      precio: Number(opt.dataset.price),
    });

    renderServicios();
    updateTotals();
    showToast("Servicio agregado.");
  });

  // Recalcular totales
  const updateTotals = () => {
    const brutoProd = state.productos.reduce(
      (s, p) => s + p.cantidad * p.precio,
      0,
    );
    const descProd = state.productos.reduce((s, p) => s + p.descuento, 0);
    const subProd = Math.max(0, brutoProd - descProd);
    const subServ = state.servicios.reduce(
      (s, srv) => s + srv.cantidad * srv.precio,
      0,
    );
    const total = subProd + subServ;

    document.getElementById("pcSubtotalProductos").textContent =
      `Subtotal Productos: ${formatCOP(subProd)}`;
    document.getElementById("pcSubtotalServicios").textContent =
      `Subtotal Servicios: ${formatCOP(subServ)}`;
    document.getElementById("resProd").textContent = formatCOP(brutoProd);
    document.getElementById("resServ").textContent = formatCOP(subServ);
    document.getElementById("resDesc").textContent = formatCOP(descProd);
    document.getElementById("resTotal").textContent = formatCOP(total);
    document.getElementById("montoRecibido").value = total;
  };

  // Guardar venta
  document.getElementById("pcVentaForm").addEventListener("submit", (e) => {
    e.preventDefault();
    if (state.productos.length === 0) {
      goToStep(2);
      return showToast("Agrega al menos un producto antes de confirmar.");
    }
    document.getElementById("pcStatusBadge").textContent = "CONFIRMADA";
    showToast("Venta registrada correctamente.");
  });

  // Inicializar vista
  renderProductos();
  renderServicios();
  goToStep(currentStep);
});
