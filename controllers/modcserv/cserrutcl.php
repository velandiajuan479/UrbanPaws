<?php

require_once __DIR__ . '/cserbase.php';
require_once __DIR__ . '/../../models/modmserv/mserrut.php';
require_once __DIR__ . '/../../models/musupef.php';
require_once __DIR__ . '/../../models/musuubi.php';

$iduser = servRequireLogin();
$esCliente = servIsCliente($iduser);

if (!$esCliente) {
    servFlash('danger', 'Las rutas disponibles son para el perfil Cliente.');
    servRedirect(servIsAdmin($iduser) || servIsPaseador($iduser) ? 12 : 1);
}

$mserrut = new mServRut();
$musupef = new mUsuPef();
$musuubi = new mUsuUbi();
$dtCli = null;
$dtUbi = null;
$idubi = null;
$latCli = null;
$lngCli = null;
$modoUbicacion = 'sin-ubicacion';
$radioKm = 10.0;

$musupef->setIduser($iduser);
$dtCli = $musupef->getOne();

if ($dtCli && !empty($dtCli['idubi'])) {
    $idubi = (int) $dtCli['idubi'];
    $dtUbi = $musuubi->getOne($idubi);
    if ($dtUbi && is_numeric($dtUbi['latubi']) && is_numeric($dtUbi['lngubi'])) {
        $latCli = (float) $dtUbi['latubi'];
        $lngCli = (float) $dtUbi['lngubi'];
    }
}

$mserrut->setIdubi(null);
$rutas = $mserrut->getActivas();
$datAll = [];

if ($latCli !== null && $lngCli !== null) {
    $modoUbicacion = 'cercanas';
    foreach ($rutas as $ruta) {
        if (!is_numeric($ruta['lat_ini']) || !is_numeric($ruta['lng_ini'])) {
            continue;
        }

        $distancia = servDistanciaKm($latCli, $lngCli, $ruta['lat_ini'], $ruta['lng_ini']);
        if ($distancia <= $radioKm) {
            $ruta['distancia_cliente_km'] = $distancia;
            $datAll[] = $ruta;
        }
    }

    usort($datAll, function ($a, $b) {
        return $a['distancia_cliente_km'] <=> $b['distancia_cliente_km'];
    });
} elseif ($idubi !== null) {
    $modoUbicacion = 'zona';
    foreach ($rutas as $ruta) {
        if ((int) $ruta['idubi'] === $idubi) {
            $datAll[] = $ruta;
        }
    }
} else {
    $modoUbicacion = 'todas';
    $datAll = $rutas;
}

$mapRutas = [];
foreach ($datAll as $ruta) {
    if (!is_numeric($ruta['lat_ini']) || !is_numeric($ruta['lng_ini'])) {
        continue;
    }

    $mapRutas[] = [
        'idrut' => (int) $ruta['idrut'],
        'nomrut' => $ruta['nomrut'],
        'lat_ini' => (float) $ruta['lat_ini'],
        'lng_ini' => (float) $ruta['lng_ini'],
        'lat_fin' => is_numeric($ruta['lat_fin']) ? (float) $ruta['lat_fin'] : null,
        'lng_fin' => is_numeric($ruta['lng_fin']) ? (float) $ruta['lng_fin'] : null,
        'polylinerut' => $ruta['polylinerut'],
        'direccion_rut' => $ruta['direccion_rut'],
        'direccion_fin' => $ruta['direccion_fin'],
        'precioini' => (float) $ruta['precioini'],
        'paseador' => trim((string) ($ruta['prinom'] ?? '') . ' ' . (string) ($ruta['priapel'] ?? '')),
        'distancia_cliente_km' => isset($ruta['distancia_cliente_km']) ? (float) $ruta['distancia_cliente_km'] : null,
    ];
}

$latMap = $latCli !== null ? $latCli : 4.7110;
$lngMap = $lngCli !== null ? $lngCli : -74.0721;

$flash = servTakeFlash();
?>
