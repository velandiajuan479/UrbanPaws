<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este proceso solo se puede ejecutar por consola.');
}

date_default_timezone_set('America/Bogota');

require_once __DIR__ . '/../models/env.php';
require_once __DIR__ . '/../models/modmserv/mserpas.php';
require_once __DIR__ . '/../models/modmserv/msernotif.php';

$modelo = new mServPas();
$ids = $modelo->expirarVencidas();

foreach ($ids as $idpas) {
    $modelo->setIdpas((int) $idpas);
    $paseo = $modelo->getOne();
    if ($paseo) {
        mServNotif::estado($paseo, 'Expirado');
    }
}

echo '[' . date('Y-m-d H:i:s') . '] Solicitudes expiradas: ' . count($ids) . PHP_EOL;
