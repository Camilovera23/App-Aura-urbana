<?php
/**
 * ===================================================================
 * AURA URBANA - Controlador de Ventas y Facturación
 * ===================================================================
 */
class VentaController
{
    private Venta $ventaModel;
    private Producto $productoModel;
    private Cliente $clienteModel;

    public function __construct()
    {
        $this->ventaModel    = new Venta();
        $this->productoModel = new Producto();
        $this->clienteModel  = new Cliente();
    }

    public function index(string $busqueda = ''): array
    {
        return $this->ventaModel->listar($busqueda);
    }

    public function clientesDisponibles(): array
    {
        return $this->clienteModel->listar('', 1, 1000);
    }

    public function productosDisponibles(): array
    {
        return $this->productoModel->listar();
    }

    /**
     * Procesa el formulario de nueva venta (factura)
     * Espera: cliente_id, producto_id[] (array), cantidad[] (array), metodo_pago
     */
    public function registrar(array $post): array
    {
        $clienteId  = (int) ($post['cliente_id'] ?? 0);
        $productos  = $post['producto_id'] ?? [];
        $cantidades = $post['cantidad'] ?? [];
        $metodoPago = limpiar($post['metodo_pago'] ?? 'Efectivo');

        if ($clienteId <= 0 || empty($productos)) {
            return ['ok' => false, 'mensaje' => 'Debes seleccionar un cliente y al menos una prenda.'];
        }

        $items = [];
        foreach ($productos as $indice => $productoId) {
            $productoId = (int) $productoId;
            $cantidad   = (int) ($cantidades[$indice] ?? 0);

            if ($productoId <= 0 || $cantidad <= 0) {
                continue;
            }

            $producto = $this->productoModel->obtenerPorId($productoId);

            if (!$producto) {
                return ['ok' => false, 'mensaje' => "El producto seleccionado no existe."];
            }

            if ($producto['stock'] < $cantidad) {
                return ['ok' => false, 'mensaje' => "Stock insuficiente para \"{$producto['nombre']}\". Disponible: {$producto['stock']}."];
            }

            $items[] = [
                'id'       => $productoId,
                'cantidad' => $cantidad,
                'precio'   => (float) $producto['precio_venta'],
            ];
        }

        if (empty($items)) {
            return ['ok' => false, 'mensaje' => 'Debes agregar al menos una prenda válida a la factura.'];
        }

        try {
            $usuarioId = (int) $_SESSION['usuario_id'];
            $ventaId   = $this->ventaModel->registrarVenta($clienteId, $usuarioId, $items, $metodoPago);

            return ['ok' => true, 'mensaje' => 'Venta registrada exitosamente.', 'venta_id' => $ventaId];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error al registrar la venta: ' . $e->getMessage()];
        }
    }

    public function obtenerFacturaCompleta(int $ventaId): array|false
    {
        $factura = $this->ventaModel->obtenerFactura($ventaId);

        if (!$factura) {
            return false;
        }

        $factura['detalle'] = $this->ventaModel->obtenerDetalle($ventaId);
        return $factura;
    }
}
