-- CTRL+ · Actualización 2 (dic-2026): descripción, marca y meta descripción por producto.
-- Importar UNA vez en phpMyAdmin (base del panel). Repetirla no daña nada:
-- solo agrega columnas que falten y llena textos vacíos; no pisa lo editado en el panel.
-- Textos: solo datos publicados por el fabricante (ver src/tienda/seo_productos.json).
SET NAMES utf8mb4;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'productos' AND COLUMN_NAME = 'marca');
SET @s := IF(@c = 0, 'ALTER TABLE productos ADD COLUMN marca VARCHAR(60) NULL AFTER nombre', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'productos' AND COLUMN_NAME = 'descripcion');
SET @s := IF(@c = 0, 'ALTER TABLE productos ADD COLUMN descripcion TEXT NULL AFTER marca', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'productos' AND COLUMN_NAME = 'meta_descripcion');
SET @s := IF(@c = 0, 'ALTER TABLE productos ADD COLUMN meta_descripcion VARCHAR(170) NULL COMMENT ''Vacío = automática'' AFTER descripcion', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Corrección de nombre según el fabricante (solo si sigue con el nombre anterior)
UPDATE productos SET nombre = 'Teclado mecánico retro AJAZZ AK992 98 % (gris)' WHERE slug = 'ajazz-ak992' AND nombre = 'Teclado mecánico retro AJAZZ AK992 100 % (gris)';

UPDATE productos SET descripcion = 'Trípode ULANZI MT-78 de liberación rápida con rótula de bola (giro de 360° e inclinación de 180°), dos zapatas frías para luz o micrófono, soporte para teléfono y placa de liberación rápida de 1/4". Incluye control remoto inalámbrico desmontable (más de 10 m de alcance) y se convierte en empuñadura, extensión o selfie stick. Base de aleación de aluminio.' WHERE slug = 'ulanzi-mt-78-tripode' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'ULANZI' WHERE slug = 'ulanzi-mt-78-tripode' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Linterna de fotografía K&F Concept SP25C (KF34.063) de 25 W con 4 modos de color (blanco, amarillo, azul y rojo), CRI 96+ y hasta 4000 lux a 0,5 m. Zoom de haz de 10° a 60° y 20 gobos magnéticos para proyectar formas. Batería de 9000 mAh: hasta 70 min a 25 W o 180 min a 10 W; carga USB-C PD de 30 W. Pesa 700 g.' WHERE slug = 'kf-concept-sp25c' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'K&F Concept' WHERE slug = 'kf-concept-sp25c' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Linterna de fotografía portátil NEEWER BASICS FL10 de 10 W con CRI 95+ y hasta 1620 lux a 0,5 m. Batería de 7500 mAh con hasta 180 min a máxima potencia y carga por USB-C. Incluye snoot de silicona, 20 filtros gobo, bolsa de terciopelo y cable USB-C. Mide 155 × 53,5 mm y pesa 416 g.' WHERE slug = 'neewer-fl10' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-fl10' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Varilla de luz RGB magnética NEEWER BASICS TL96RGB de 6 W con 96 LED, CRI 97+, temperatura de 2500 a 8500 K y color RGB de 0 a 360°. Hasta 800 lux a 0,5 m. Batería de 2500 mAh con unas 2 h al 100 % y carga USB-C. Pesa 134 g.' WHERE slug = 'neewer-tl96-rgb' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-tl96-rgb' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Luz de relleno LED RGB inflable de mano NEEWER BASICS GC30C de 30 W y 90 cm. CRI 95, temperatura de 2700 a 6500 K, hasta 3000 lux a 0,5 m y 17 efectos de escena. Batería de 5000 mAh con 70 min al 100 %. Pesa 377 g e incluye base magnética, cable USB-C, inflador y bolsa.' WHERE slug = 'neewer-gc30c' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-gc30c' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Luz LED NEEWER SL30 para foto y video. Escríbenos por WhatsApp para confirmar especificaciones y disponibilidad.' WHERE slug = 'neewer-sl30' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-sl30' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Luz de relleno LED bicolor inflable de mano NEEWER BASICS GC21B de 21 W, 90 cm inflada y 320 LED. CRI 95, temperatura de 2700 a 6500 K y hasta 1300 lux a 0,5 m. Batería de 2500 mAh con 50 min al 100 % y carga USB-C. Pesa 260 g e incluye base magnética, cable USB-C y bolsa.' WHERE slug = 'neewer-gc21b' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-gc21b' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Luz de relleno LED inflable de mano NEEWER BASICS GC10B, bicolor, de 10 W. Ligera y fácil de transportar para retrato, video y creación de contenido.' WHERE slug = 'neewer-gc10b' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-gc10b' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Varilla de luz RGB magnética NEEWER TL21C de 10 W con control desde app, 195 LED, CRI 95+, temperatura de 2500 a 8500 K y 17 efectos de escena. Hasta 730 lux a 0,5 m. Batería de 2550 mAh con 140 min al 100 % y carga rápida USB-C PD. Roscas de 1/4" en ambos extremos; pesa 270 g.' WHERE slug = 'neewer-tl21c-rgb' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-tl21c-rgb' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Luz de video RGB magnética NEEWER RGB62 de 6 W con control por app vía Bluetooth, 61 LED, CRI 97+, temperatura de 2500 a 8500 K y color RGB de 0 a 360°. Hasta 800 lux a 0,5 m. Batería de 2000 mAh con 2,6 h al 100 %. Rosca de 1/4" y zapata fría; pesa 110 g e incluye difusor.' WHERE slug = 'neewer-rgb62' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'NEEWER' WHERE slug = 'neewer-rgb62' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'SSD Crucial P310 de 1 TB (CT1000P310SSD2) en formato M.2 2230, PCIe 4.0 NVMe, con lectura secuencial de hasta 7100 MB/s y escritura de hasta 6000 MB/s. Formato pequeño usado en consolas portátiles como Steam Deck y ASUS ROG Ally y en algunas laptops. Garantía de fábrica de 5 años o hasta el TBW máximo.' WHERE slug = 'crucial-p310-1tb' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'Crucial' WHERE slug = 'crucial-p310-1tb' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Carcasa magnética ULANZI MA55 (M097) para SSD M.2 NVMe 2230 y 2242 de hasta 2 TB, con transferencia de hasta 10 Gbps (USB 3.2 Gen 2). Cuerpo de aluminio con ventilador integrado, entrada de carga USB-C PD de hasta 100 W y tres puertos USB-C. Compatible con Windows, macOS, Linux, iOS e iPadOS. SSD no incluido.' WHERE slug = 'ulanzi-ma55-carcasa-ssd' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'ULANZI' WHERE slug = 'ulanzi-ma55-carcasa-ssd' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Tableta gráfica XP-PEN Deco 01 V3 con área activa de 10 × 6,25 pulgadas, 16 384 niveles de presión, inclinación de 60° y resolución de 5080 LPI. Lápiz sin batería, 8 teclas de acceso rápido y conexión USB. Compatible con Windows, macOS, Android, ChromeOS y Linux.' WHERE slug = 'xp-pen-deco-01-v3' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'XP-PEN' WHERE slug = 'xp-pen-deco-01-v3' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Tableta gráfica XP-PEN Deco Pro MW de 2.ª generación (MT0962B) con área de trabajo de 9 × 6 pulgadas, 16K niveles de presión, inclinación de 60° y 5080 LPI. Conexión Bluetooth 5.0 o por cable USB-C, batería de más de 10 h y lápiz X3 Pro. El control remoto inalámbrico se vende por separado.' WHERE slug = 'xp-pen-deco-pro-mw-2' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'XP-PEN' WHERE slug = 'xp-pen-deco-pro-mw-2' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Combo: micrófono inalámbrico DJI Mic Mini 2 (2 transmisores, 1 receptor y estuche de carga) más el kit de cubierta frontal magnética multicolor para cambiarle el color. Se vende solo en combo.' WHERE slug = 'combo-dji-mic-mini-2-cubierta' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'DJI' WHERE slug = 'combo-dji-mic-mini-2-cubierta' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Audífonos QKZ FiLe con cable y micrófono, para música, juegos y llamadas. Color blanco.' WHERE slug = 'qkz-file-blanco' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'QKZ' WHERE slug = 'qkz-file-blanco' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Audífonos QKZ FiLe con cable y micrófono, para música, juegos y llamadas. Color negro.' WHERE slug = 'qkz-file-negro' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'QKZ' WHERE slug = 'qkz-file-negro' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Audífonos QKZ FiLe con cable y micrófono, para música, juegos y llamadas. Color púrpura.' WHERE slug = 'qkz-file-purpura' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'QKZ' WHERE slug = 'qkz-file-purpura' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Teclado mecánico compacto AJAZZ NK61 al 60 % con iluminación LED. Color negro.' WHERE slug = 'ajazz-nk61' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'AJAZZ' WHERE slug = 'ajazz-nk61' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Teclado mecánico gaming AJAZZ AK820 en formato 75 %. Color negro.' WHERE slug = 'ajazz-ak820' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'AJAZZ' WHERE slug = 'ajazz-ak820' AND (marca IS NULL OR marca = '');
UPDATE productos SET descripcion = 'Teclado mecánico retro AJAZZ AK992 con distribución al 98 % (99 teclas y perilla), montaje gasket, interruptores intercambiables en caliente (hot-swap) y N-key rollover. Conexión por cable USB-C de 1,6 m y retroiluminación de un color. Compatible con Windows y macOS. Color gris.' WHERE slug = 'ajazz-ak992' AND (descripcion IS NULL OR descripcion = '');
UPDATE productos SET marca = 'AJAZZ' WHERE slug = 'ajazz-ak992' AND (marca IS NULL OR marca = '');
