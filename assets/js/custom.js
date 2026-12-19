document.addEventListener('DOMContentLoaded', function () {

    const btnToggle = document.getElementById('btnToggleSidebar');
    const sidebar = document.getElementById('sidebarPrincipal');

    if (btnToggle && sidebar) {
        btnToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });

        // Cierra el sidebar al hacer click fuera en móvil
        document.addEventListener('click', function (e) {
            if (window.innerWidth < 992 &&
                !sidebar.contains(e.target) &&
                !btnToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }

    // --- Auto-cierre de alertas tipo toast/alert ------------------------
    document.querySelectorAll('.alert-auto-close').forEach(function (alerta) {
        setTimeout(function () {
            const instancia = bootstrap.Alert.getOrCreateInstance(alerta);
            instancia.close();
        }, 4000);
    });

    // --- Búsqueda dinámica en tablas (filtra filas en tiempo real) ------
    document.querySelectorAll('[data-filtro-tabla]').forEach(function (input) {
        input.addEventListener('keyup', function () {
            const texto = input.value.toLowerCase();
            const tablaId = input.getAttribute('data-filtro-tabla');
            const filas = document.querySelectorAll('#' + tablaId + ' tbody tr');

            filas.forEach(function (fila) {
                fila.style.display = fila.textContent.toLowerCase().includes(texto) ? '' : 'none';
            });
        });
    });

    // --- Confirmación genérica de eliminación (modal Bootstrap) --------
    document.querySelectorAll('.btn-eliminar').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const form = document.getElementById(btn.dataset.formId);
            const nombreEl = document.getElementById('nombreRegistroEliminar');
            if (nombreEl) nombreEl.textContent = btn.dataset.nombre || '';
            document.getElementById('formEliminarAccion').onsubmit = null;
            if (form) {
                document.getElementById('btnConfirmarEliminar').onclick = function () {
                    form.submit();
                };
            }
        });
    });
});

/**
 * Módulo de facturación: agrega filas dinámicas de productos
 * y calcula subtotal / IVA / total en tiempo real.
 */
const FacturaModulo = (function () {
    let contador = 0;

    function agregarFila(productos) {
        contador++;
        const tbody = document.getElementById('tablaProductosFactura');
        const fila = document.createElement('tr');
        fila.id = 'fila-' + contador;

        let opciones = '<option value="">-- Seleccione una prenda --</option>';
        productos.forEach(function (p) {
            opciones += `<option value="${p.id}" data-precio="${p.precio_venta}" data-stock="${p.stock}">
                ${p.codigo} - ${p.nombre} (${p.talla}, ${p.color}) - Stock: ${p.stock}
            </option>`;
        });

        fila.innerHTML = `
            <td>
                <select class="form-select form-select-sm" name="producto_id[]" onchange="FacturaModulo.actualizarPrecio(this)" required>
                    ${opciones}
                </select>
            </td>
            <td style="width:110px">
                <input type="number" class="form-control form-control-sm" name="cantidad[]" value="1" min="1" onchange="FacturaModulo.calcularTotales()" required>
            </td>
            <td style="width:130px" class="precio-unitario text-end">$ 0</td>
            <td style="width:130px" class="subtotal-linea text-end fw-semibold">$ 0</td>
            <td style="width:50px" class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="FacturaModulo.eliminarFila('${fila.id}')">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(fila);
    }

    function eliminarFila(id) {
        document.getElementById(id)?.remove();
        calcularTotales();
    }

    function actualizarPrecio(select) {
        const fila = select.closest('tr');
        const opcion = select.options[select.selectedIndex];
        const precio = parseFloat(opcion.dataset.precio || 0);
        fila.querySelector('.precio-unitario').textContent = formatoMonedaJS(precio);
        calcularTotales();
    }

    function calcularTotales() {
        let subtotal = 0;
        document.querySelectorAll('#tablaProductosFactura tr').forEach(function (fila) {
            const select = fila.querySelector('select[name="producto_id[]"]');
            const cantidadInput = fila.querySelector('input[name="cantidad[]"]');
            if (!select || !cantidadInput) return;

            const opcion = select.options[select.selectedIndex];
            const precio = parseFloat(opcion?.dataset.precio || 0);
            const cantidad = parseInt(cantidadInput.value || 0);
            const lineaSubtotal = precio * cantidad;

            fila.querySelector('.subtotal-linea').textContent = formatoMonedaJS(lineaSubtotal);
            subtotal += lineaSubtotal;
        });

        const iva = subtotal * 0.19;
        const total = subtotal + iva;

        document.getElementById('resumenSubtotal').textContent = formatoMonedaJS(subtotal);
        document.getElementById('resumenIva').textContent = formatoMonedaJS(iva);
        document.getElementById('resumenTotal').textContent = formatoMonedaJS(total);
    }

    function formatoMonedaJS(valor) {
        return '$ ' + Math.round(valor).toLocaleString('es-CO');
    }

    return { agregarFila, eliminarFila, actualizarPrecio, calcularTotales };
})();
