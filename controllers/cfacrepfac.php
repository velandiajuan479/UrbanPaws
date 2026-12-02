<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once("models/mfacrepfac.php");
require_once("models/musupef.php");

$iduserSesion = isset($_SESSION["iduser"]) ? (int) $_SESSION["iduser"] : 0;

$musupef = new mUsuPef();
$musupef->setIduser($iduserSesion);
$dtPerfil = $musupef->getOne();

$esAdmin = false;
if (is_array($dtPerfil) && !empty($dtPerfil["nomperf"])) {
    $perfiles = array_map("trim", explode(",", (string) $dtPerfil["nomperf"]));
    $esAdmin = in_array("Admin", $perfiles, true) || in_array("Administrador", $perfiles, true);
}

$fechaInicio = isset($_GET["fecha_inicio"]) && $_GET["fecha_inicio"] !== "" ? (string) $_GET["fecha_inicio"] : NULL;
$fechaFin = isset($_GET["fecha_fin"]) && $_GET["fecha_fin"] !== "" ? (string) $_GET["fecha_fin"] : NULL;
$estado = isset($_GET["estado"]) && $_GET["estado"] !== "" ? (string) $_GET["estado"] : NULL;
$cliente = isset($_GET["cliente"]) && $_GET["cliente"] !== "" ? trim((string) $_GET["cliente"]) : NULL;

$iduser = NULL;
if ($esAdmin) {
    $iduser = isset($_GET["iduser"]) && $_GET["iduser"] !== "" ? (int) $_GET["iduser"] : NULL;
} elseif ($iduserSesion > 0) {
    $iduser = $iduserSesion;
}

$mfacrepfac = new mfacrepfac();
$mfacrepfac->setFechaInicio($fechaInicio);
$mfacrepfac->setFechaFin($fechaFin);
$mfacrepfac->setEstado($estado);
$mfacrepfac->setCliente($cliente);
$mfacrepfac->setIduser($iduser);

$datResumen = $mfacrepfac->getResumen();
$datPeriodo = $mfacrepfac->getPorPeriodo();
$datEstado = $mfacrepfac->getPorEstado();
$datFacturas = $mfacrepfac->getFacturasReporte();

?>
