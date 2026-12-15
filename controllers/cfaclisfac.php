<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once("models/mfaclisfac.php");
require_once("models/mfacfac.php");
require_once("models/musupef.php");

$iduserSesion = isset($_SESSION["iduser"]) ? (int) $_SESSION["iduser"] : 0;
$ope = isset($_REQUEST["ope"]) ? $_REQUEST["ope"] : NULL;
$idfac = isset($_REQUEST["idfac"]) ? (int) $_REQUEST["idfac"] : 0;

$musupef = new mUsuPef();
$musupef->setIduser($iduserSesion);
$dtPerfil = $musupef->getOne();

$esAdmin = false;
if (is_array($dtPerfil) && !empty($dtPerfil["nomperf"])) {
    $perfiles = array_map("trim", explode(",", (string) $dtPerfil["nomperf"]));
    $esAdmin = in_array("Admin", $perfiles, true) || in_array("Administrador", $perfiles, true);
}

if (empty($_SESSION["token_fac"])) {
    $_SESSION["token_fac"] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION["token_fac"];
$tokenValido = isset($_POST["csrf_token"])
    && is_string($_POST["csrf_token"])
    && hash_equals($csrfToken, $_POST["csrf_token"]);

$errorFactura = NULL;

if ($ope === "pagar" && $idfac > 0 && $_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$tokenValido) {
        $errorFactura = "No se pudo validar la acción. Recarga la página e inténtalo de nuevo.";
    } else {
        $mfacfac = new mfacfac();
        $mfacfac->marcarPagada($idfac);
        header("Location: home.php?pg=19");
        exit();
    }
}

$cliente = isset($_GET["cliente"]) && $_GET["cliente"] !== "" ? trim((string) $_GET["cliente"]) : NULL;
$estado = isset($_GET["estado"]) && $_GET["estado"] !== "" ? (string) $_GET["estado"] : NULL;
$fechaInicio = isset($_GET["fecha_inicio"]) && $_GET["fecha_inicio"] !== "" ? (string) $_GET["fecha_inicio"] : NULL;
$fechaFin = isset($_GET["fecha_fin"]) && $_GET["fecha_fin"] !== "" ? (string) $_GET["fecha_fin"] : NULL;
$montoMin = isset($_GET["monto_min"]) && $_GET["monto_min"] !== "" ? (string) $_GET["monto_min"] : NULL;
$montoMax = isset($_GET["monto_max"]) && $_GET["monto_max"] !== "" ? (string) $_GET["monto_max"] : NULL;

$iduser = NULL;
if ($esAdmin) {
    $iduser = isset($_GET["iduser"]) && $_GET["iduser"] !== "" ? (int) $_GET["iduser"] : NULL;
} elseif ($iduserSesion > 0) {
    $iduser = $iduserSesion;
}

$mfaclisfac = new mfaclisfac();
$mfaclisfac->setCliente($cliente);
$mfaclisfac->setEstado($estado);
$mfaclisfac->setFechaInicio($fechaInicio);
$mfaclisfac->setFechaFin($fechaFin);
$mfaclisfac->setMontoMin($montoMin);
$mfaclisfac->setMontoMax($montoMax);
$mfaclisfac->setIduser($iduser);
$mfaclisfac->setIdfac($idfac);

$datAll = $mfaclisfac->getFiltered();
$totalRegistros = count($datAll);

$dton = NULL;
if (isset($_GET["ope"]) && $_GET["ope"] === "edi" && $idfac > 0) {
    $mfaclisfac->setIdfac($idfac);
    $dton = $mfaclisfac->getOne();
}

?>
