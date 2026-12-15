<?php
require_once '../models/helpers.php';
require_once '../models/musuperm.php';
require_once '../models/musuval.php';

$dest = '../home.php?pg=6';
up_controller_guard($dest);

// Solo quien tenga asignada la página de validación (pg=6) puede aprobar o rechazar.
if (!up_puede_ver(6)) {
    http_response_code(403);
    exit('Acceso denegado.');
}

$ope    = $_POST['ope'] ?? '';
$iduser = (int) ($_POST['iduser'] ?? 0);
$idcert = (int) ($_POST['idcert'] ?? 0);
$val    = new mUsuVal();

// Solicitudes "Quiero ser paseador" (certificado de antecedentes en validación)
if ($idcert > 0 && ($ope === 'aprobar_sol' || $ope === 'rechazar_sol')) {
    $aprobar = ($ope === 'aprobar_sol');
    $res = $val->resolverSolicitud($idcert, $aprobar, (int) $_SESSION['iduser'], trim((string) ($_POST['obsrev'] ?? '')));
    header('Location: ' . $dest . ($res ? '&ok=' . ($aprobar ? 'aprobado' : 'rechazado') : '&err=nopendiente'));
    exit();
}

// Flujo anterior: paseadores creados con estusr = 0
if ($iduser > 0 && ($ope === 'aprobar' || $ope === 'rechazar')) {
    $res = $val->validar($iduser, $ope === 'aprobar' ? 1 : 2);
    header('Location: ' . $dest . ($res ? '&ok=' . ($ope === 'aprobar' ? 'aprobado' : 'rechazado') : '&err=nopendiente'));
    exit();
}

header('Location: ' . $dest);
exit();