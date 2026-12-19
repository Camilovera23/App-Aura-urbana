-- Asigna las fotos de assets/img/ a los productos. Ejecutar en phpMyAdmin (pestaña SQL),
-- sobre la base de datos de Aura Urbana. Puedes cambiar qué foto va con cada código.
UPDATE productos SET imagen = 'ropa1.webp' WHERE codigo = 'BUZ-001';
UPDATE productos SET imagen = 'ropa2.webp' WHERE codigo = 'PAN-001';
UPDATE productos SET imagen = 'ropa3.webp' WHERE codigo = 'GOR-001';
UPDATE productos SET imagen = 'ropa4.webp' WHERE codigo = 'ACC-001';
UPDATE productos SET imagen = 'ropa5.webp' WHERE codigo = 'CAM-001';
UPDATE productos SET imagen = 'ropa6.webp' WHERE codigo = 'CAM-002';
