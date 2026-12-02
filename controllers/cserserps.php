<?php

require_once("models/mserpas.php");
require_once("models/mfacfac.php");

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/* ========================= RECEPCIÓN DE DATOS ========================= */
// El iduser se toma de la sesión (al iniciar sesión con credenciales).
// Si no hay sesión, se permite pasar por URL (ej: index.php?pg=15&iduser=5)
$iduser = isset($_SESSION["iduser"]) ? $_SESSION["iduser"] : (isset($_REQUEST["iduser"]) ? $_REQUEST["iduser"] : NULL);
$idpas  = isset($_REQUEST["idpas"])  ? $_REQUEST["idpas"]  : NULL;
$ope    = isset($_REQUEST["ope"])    ? $_REQUEST["ope"]    : NULL;

$mserpas = new mServPas();
$mfacfac = new mfacfac();

if (empty($_SESSION["token_fac"])) {
    $_SESSION["token_fac"] = bin2hex(random_bytes(32));
}
$csrfTokenFactura = $_SESSION["token_fac"];
$errorFactura = NULL;

/* ===============================
   FINALIZAR PASEO (genera la factura)
================================ */
if ($ope === "finalizar" && $idpas && $_SERVER["REQUEST_METHOD"] === "POST") {
    $token = isset($_POST["csrf_token"]) ? $_POST["csrf_token"] : "";

    if (!is_string($token) || !hash_equals($csrfTokenFactura, $token)) {
        $errorFactura = "No se pudo validar la acción. Recarga la página e inténtalo de nuevo.";
    } else {
        $resultado = $mfacfac->generarDesdePaseo($idpas);

        if (!empty($resultado["error"])) {
            $errorFactura = $resultado["error"];
        } else {
            header("Location: home.php?pg=17&idfac=" . (int) $resultado["idfac"]);
            exit();
        }
    }
}

/* ===============================
   ACEPTAR SOLICITUD
================================ */
if ($ope == "aceptar" AND $idpas) {
    $mserpas->setIdpas($idpas);
    $mserpas->setEstapas("Aceptado");
    $mserpas->updEstado();

    header("Location: index.php?pg=15&iduser=" . $iduser);
    exit();
}

/* ===============================
   RECHAZAR SOLICITUD
================================ */
if ($ope == "rechazar" AND $idpas) {
    $mserpas->setIdpas($idpas);
    $mserpas->setEstapas("Rechazado");
    $mserpas->updEstado();

    header("Location: index.php?pg=15&iduser=" . $iduser);
    exit();
}

/* ===============================
   LISTAR SOLICITUDES DE LAS RUTAS DEL PASEADOR
================================ */
$datAll = [];
if ($iduser) {
    $mserpas->setIduser($iduser);
    $datAll = $mserpas->getByPaseador();

    foreach ($datAll as &$fila) {
        $factura = $mfacfac->getByPaseo((int) $fila["idpas"]);
        $fila["idfac"] = $factura ? (int) $factura["idfac"] : 0;
    }
    unset($fila);
}

// IMPORTANTE: NO incluir la vista aquí.
// La vista (vserserps.php) es quien incluye a este controlador.
?>
