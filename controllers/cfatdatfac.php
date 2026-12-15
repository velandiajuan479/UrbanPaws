<?php

require_once("models/mfacfac.php");
require_once("models/mfatdatfac.php");

$idfac = isset($_GET["idfac"]) ? (int) $_GET["idfac"] : 0;

$mfacfac = new mfacfac();
$mfatdatfac = new mfatdatfac();

$datFacturas = $mfacfac->getAll();

if ($idfac <= 0 && $datFacturas) {
    $idfac = (int) $datFacturas[0]["idfac"];
}

$dtFactura = null;
$datDetalle = [];
$subtotalDetalle = 0;

if ($idfac > 0) {
    $mfacfac->setIdfac($idfac);
    $dtFactura = $mfacfac->getOne();
    $datDetalle = $mfatdatfac->getByFactura($idfac);

    foreach ($datDetalle as $linea) {
        $subtotalDetalle += (float) ($linea["subtotal"] ?? 0);
    }
}

?>
