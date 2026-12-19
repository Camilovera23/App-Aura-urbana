<?php
/**
 * ===================================================================
 * AURA URBANA - Modelo Producto
 * CRUD de inventario de prendas + control de stock
 * ===================================================================
 */
class Producto
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar(string $busqueda = '', string $categoria = ''): array
    {
        $condiciones = [];
        $params = [];

        if ($busqueda !== '') {
            $condiciones[] = "(nombre LIKE :b OR codigo LIKE :b OR color LIKE :b)";
            $params['b'] = '%' . $busqueda . '%';
        }

        if ($categoria !== '') {
            $condiciones[] = "categoria = :categoria";
            $params['categoria'] = $categoria;
        }

        $where = count($condiciones) ? 'WHERE ' . implode(' AND ', $condiciones) : '';

        $sql = "SELECT * FROM productos $where ORDER BY nombre ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function obtenerPorId(int $id): array|false
    {
        $sql = "SELECT * FROM productos WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function crear(array $datos): int
    {
        $sql = "INSERT INTO productos
                (codigo, nombre, categoria, talla, color, descripcion, precio_compra, precio_venta, stock, stock_minimo, estado)
                VALUES
                (:codigo, :nombre, :categoria, :talla, :color, :descripcion, :precio_compra, :precio_venta, :stock, :stock_minimo, 1)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'codigo'        => $datos['codigo'],
            'nombre'        => $datos['nombre'],
            'categoria'     => $datos['categoria'],
            'talla'         => $datos['talla'],
            'color'         => $datos['color'],
            'descripcion'   => $datos['descripcion'] ?? null,
            'precio_compra' => $datos['precio_compra'] ?? 0,
            'precio_venta'  => $datos['precio_venta'],
            'stock'         => $datos['stock'] ?? 0,
            'stock_minimo'  => $datos['stock_minimo'] ?? 5,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool
    {
        $sql = "UPDATE productos SET
                    codigo         = :codigo,
                    nombre         = :nombre,
                    categoria      = :categoria,
                    talla          = :talla,
                    color          = :color,
                    descripcion    = :descripcion,
                    precio_compra  = :precio_compra,
                    precio_venta   = :precio_venta,
                    stock          = :stock,
                    stock_minimo   = :stock_minimo
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'codigo'        => $datos['codigo'],
            'nombre'        => $datos['nombre'],
            'categoria'     => $datos['categoria'],
            'talla'         => $datos['talla'],
            'color'         => $datos['color'],
            'descripcion'   => $datos['descripcion'] ?? null,
            'precio_compra' => $datos['precio_compra'] ?? 0,
            'precio_venta'  => $datos['precio_venta'],
            'stock'         => $datos['stock'] ?? 0,
            'stock_minimo'  => $datos['stock_minimo'] ?? 5,
            'id'            => $id,
        ]);
    }

    public function eliminar(int $id): bool
    {
        $sql = "DELETE FROM productos WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function existeCodigo(string $codigo, ?int $idExcluir = null): bool
    {
        $sql = "SELECT COUNT(*) FROM productos WHERE codigo = :codigo";
        $params = ['codigo' => $codigo];

        if ($idExcluir !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $idExcluir;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function descontarStock(int $id, int $cantidad): bool
    {
        $sql = "UPDATE productos SET stock = stock - :cantidad WHERE id = :id AND stock >= :cantidad2";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['cantidad' => $cantidad, 'cantidad2' => $cantidad, 'id' => $id]);
    }

    public function totalProductos(): int
    {
        return (int) $this->db->query("SELECT COALESCE(SUM(stock),0) FROM productos WHERE estado = 1")->fetchColumn();
    }

    public function productosStockBajo(): array
    {
        $sql = "SELECT * FROM productos WHERE stock <= stock_minimo AND estado = 1 ORDER BY stock ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function contarStockBajo(): int
    {
        $sql = "SELECT COUNT(*) FROM productos WHERE stock <= stock_minimo AND estado = 1";
        return (int) $this->db->query($sql)->fetchColumn();
    }
}
