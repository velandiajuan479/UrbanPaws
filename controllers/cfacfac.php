<?php

require_once("models/mfacfac.php");
require_once("models/mfatdatfac.php");

$idfac = isset($_REQUEST["idfac"]) ? (int) $_REQUEST["idfac"] : 0;

$mfacfac = new mfacfac();
$mfatdatfac = new mfatdatfac();

$datAll = $mfacfac->getAll();

if ($idfac <= 0 && $datAll) {
    $idfac = (int) $datAll[0]["idfac"];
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
