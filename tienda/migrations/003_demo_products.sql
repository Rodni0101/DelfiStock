USE DelfiStock;

INSERT INTO categorias (nombre) VALUES ('Tecnología'),('Accesorios'),('Hogar'),('Moda')
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);

-- Imágenes de demostración públicas (Unsplash). En producción reemplázalas
-- por fotografías propias o con licencia comercial.
UPDATE productos SET imagen='https://images.unsplash.com/photo-1548611716-f156c633d514?auto=format&fit=crop&w=900&q=80' WHERE sku='DLF-TEC-001';
UPDATE productos SET imagen='https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80' WHERE sku='DLF-AUD-002';
UPDATE productos SET imagen='https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80' WHERE sku='DLF-MOC-003';
UPDATE productos SET imagen='https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=900&q=80' WHERE sku='DLF-BOT-004';
UPDATE productos SET imagen='https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80' WHERE sku='DLF-LAM-005';
UPDATE productos SET imagen='https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80' WHERE sku='DLF-CAM-006';

INSERT INTO productos (categoria_id,nombre,descripcion,marca,sku,precio,stock,imagen)
SELECT c.id,v.nombre,v.descripcion,v.marca,v.sku,v.precio,v.stock,v.imagen FROM categorias c JOIN (
SELECT 'Tecnología' categoria,'Smartphone Nova X' nombre,'Pantalla brillante, cámara dual y batería para todo el día.' descripcion,'Nova' marca,'DLF-SMA-007' sku,899900 precio,7 stock,'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80' imagen UNION ALL
SELECT 'Accesorios','Tenis urbanos blancos','Diseño cómodo para acompañar tus recorridos diarios.','Delfines','DLF-TEN-008',189900,11,'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80' UNION ALL
SELECT 'Hogar','Cafetera compacta','Prepara café de forma sencilla en cualquier espacio.','Lumen','DLF-CAF-009',219900,6,'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80' UNION ALL
SELECT 'Moda','Gorra azul océano','Gorra ligera con estilo inspirado en el mar.','Delfines','DLF-GOR-010',49900,14,'https://images.unsplash.com/photo-1521369909029-2afed882baee?auto=format&fit=crop&w=900&q=80' UNION ALL
SELECT 'Tecnología','Cámara instantánea','Captura momentos especiales con estilo retro.','Pixel','DLF-CAM-011',329900,4,'https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=900&q=80' UNION ALL
SELECT 'Hogar','Planta decorativa','Un toque natural para tu escritorio o sala.','Verde','DLF-PLA-012',79900,9,'https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=900&q=80' UNION ALL
SELECT 'Accesorios','Reloj minimalista','Diseño sobrio para todos los días.','Delfines','DLF-REL-013',159900,3,'https://images.unsplash.com/photo-1524805444758-089113d48a6d?auto=format&fit=crop&w=900&q=80'
) v ON v.categoria=c.nombre
ON DUPLICATE KEY UPDATE imagen=VALUES(imagen),nombre=VALUES(nombre),precio=VALUES(precio);
