<?php
// Solicitud de un cliente para convertirse en paseador (sube su certificado de antecedentes).
require_once '../models/helpers.php';
require_once '../models/musuperm.php';
require_once '../models/mmasarchivo.php';
require_once '../models/musuval.php';

$dest = '../home.php?pg=33';
up_controller_guard($dest);

if (!up_puede_ver(33)) {
    http_response_code(403);
    exit('Acceso denegado.');
}

$iduser = (int) $_SESSION['iduser'];
$val    = new mUsuVal();

if ($val->esPaseador($iduser)) {
    header('Location: ' . $dest . '&err=yaespaseador');
    exit();
}
$ultima = $val->getSolicitudUsuario($iduser);
if ($ultima && $ultima['estcert'] === 'en_validacion') {
    header('Location: ' . $dest . '&err=enrevision');
    exit();
}

$sub = mMasArchivo::guardar('certificado', 'antec_' . $iduser, ['pdf', 'jpg', 'png'], 'uploads/antecedentes');
if (!$sub['subido']) {
    $msg = $sub['error'] ?: 'Debes adjuntar tu certificado de antecedentes.';
    header('Location: ' . $dest . '&msg=' . urlencode($msg));
    exit();
}

$nomorig = basename((string) ($_FILES['certificado']['name'] ?? 'certificado'));
if (!$val->crearSolicitud($iduser, $sub['ruta'], $nomorig)) {
    mMasArchivo::eliminar($sub['ruta']);
    header('Location: ' . $dest . '&err=guardar');
    exit();
}

header('Location: ' . $dest . '&ok=enviada');
exit();