<?php
/**
 * Tarea programada opcional (cPanel > Trabajos de cron), por ejemplo cada día a las 6:00 y 18:00:
 *   php /home1/USUARIO/controlinnovation.com/panel/app/cron_tasa.php
 * Esta carpeta está bloqueada desde la web; solo corre por línea de comandos.
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/bootstrap.php';
$t = actualizar_tasa_bcv(true);   // si hay tasa nueva, ya publica la tienda
if (!$t) publicar_seguro();        // aun sin tasa nueva, deja la tienda al día
echo $t ? "Tasa {$t['fecha']}: {$t['usd_bs']} Bs/USD ({$t['fuente']})\n" : "No se pudo leer la tasa BCV\n";
exit($t ? 0 : 1);
