<?php
/**
 * ===================================================================
 * AURA URBANA - Modelo Venta
 * Registro de ventas/facturación electrónica + detalle de productos
 * ===================================================================
 */
class Venta
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Genera el siguiente número de factura consecutivo (FAC-000001, ...)
     */
    public function generarNumeroFactura(): string
    {
        $sql = "SELECT numero_factura FROM ventas ORDER BY id DESC LIMIT 1";
        $ultimo = $this->db->query($sql)->fetchColumn();

        $consecutivo = 1;
        if ($ultimo) {
            $consecutivo = (int) substr($ultimo, 4) + 1;
        }

        return 'FAC-' . str_pad((string) $consecutivo, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Registra una venta completa (cabecera + detalle) dentro de
     * una transacción para garantizar la integridad de los datos,
     * además descuenta el stock de cada producto vendido.
     *
     * $productos = [ ['id' => 1, 'cantidad' => 2, 'precio' => 45000], ... ]
     */
    public function registrarVenta(int $clienteId, int $usuarioId, array $productos, string $metodoPago = 'Efectivo'): int
    {
        $subtotal = 0;
        foreach ($productos as $p) {
            $subtotal += $p['cantidad'] * $p['precio'];
        }
        $iva   = round($subtotal * APP_IVA, 2);
        $total = $subtotal + $iva;

        try {
            $this->db->beginTransaction();

            $numeroFactura = $this->generarNumeroFactura();

            $sql = "INSERT INTO ventas (numero_factura, cliente_id, usuario_id, subtotal, iva, total, metodo_pago, estado)
                    VALUES (:numero_factura, :cliente_id, :usuario_id, :subtotal, :iva, :total, :metodo_pago, 'Pagada')";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'numero_factura' => $numeroFactura,
                'cliente_id'     => $clienteId,
                'usuario_id'     => $usuarioId,
                'subtotal'       => $subtotal,
                'iva'            => $iva,
                'total'          => $total,
                'metodo_pago'    => $metodoPago,
            ]);

            $ventaId = (int) $this->db->lastInsertId();

            $sqlDetalle = "INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario, subtotal)
                           VALUES (:venta_id, :producto_id, :cantidad, :precio_unitario, :subtotal)";
            $stmtDetalle = $this->db->prepare($sqlDetalle);

            $productoModel = new Producto();

            foreach ($productos as $p) {
                $stmtDetalle->execute([
                    'venta_id'        => $ventaId,
                    'producto_id'     => $p['id'],
                    'cantidad'        => $p['cantidad'],
                    'precio_unitario' => $p['precio'],
                    'subtotal'        => $p['cantidad'] * $p['precio'],
                ]);

                if (!$productoModel->descontarStock((int) $p['id'], (int) $p['cantidad'])) {
                    throw new Exception('Stock insuficiente para el producto ID ' . $p['id']);
                }
            }

            $this->db->commit();
            return $ventaId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function listar(string $busqueda = '', int $limite = 50): array
    {
        $condicion = '';
        $params = [];

        if ($busqueda !== '') {
            $condicion = "WHERE v.numero_factura LIKE :b OR c.nombres LIKE :b OR c.apellidos LIKE :b OR c.documento LIKE :b";
            $params['b'] = '%' . $busqueda . '%';
        }

        $sql = "SELECT v.*, CONCAT(c.nombres, ' ', c.apellidos) AS cliente_nombre, u.nombre AS vendedor_nombre
                FROM ventas v
                INNER JOIN clientes c ON c.id = v.cliente_id
                INNER JOIN usuarios u ON u.id = v.usuario_id
                $condicion
                ORDER BY v.fecha DESC
                LIMIT $limite";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function obtenerFactura(int $ventaId): array|false
    {
        $sql = "SELECT v.*, c.nombres, c.apellidos, c.documento, c.telefono, c.direccion, c.correo,
                       u.nombre AS vendedor_nombre
                FROM ventas v
                INNER JOIN clientes c ON c.id = v.cliente_id
                INNER JOIN usuarios u ON u.id = v.usuario_id
                WHERE v.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $ventaId]);
        return $stmt->fetch();
    }

    public function obtenerDetalle(int $ventaId): array
    {
        $sql = "SELECT dv.*, p.codigo, p.nombre, p.talla, p.color
                FROM detalle_ventas dv
                INNER JOIN productos p ON p.id = dv.producto_id
                WHERE dv.venta_id = :venta_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['venta_id' => $ventaId]);
        return $stmt->fetchAll();
    }

    public function totalVentasMes(): float
    {
        $sql = "SELECT COALESCE(SUM(total),0) FROM ventas
                WHERE MONTH(fecha) = MONTH(NOW()) AND YEAR(fecha) = YEAR(NOW()) AND estado = 'Pagada'";
        return (float) $this->db->query($sql)->fetchColumn();
    }

    public function ventasRecientes(int $limite = 5): array
    {
        $sql = "SELECT v.id, v.numero_factura, v.total, v.fecha, CONCAT(c.nombres,' ',c.apellidos) AS cliente_nombre
                FROM ventas v
                INNER JOIN clientes c ON c.id = v.cliente_id
                ORDER BY v.fecha DESC
                LIMIT $limite";
        return $this->db->query($sql)->fetchAll();
    }
}
