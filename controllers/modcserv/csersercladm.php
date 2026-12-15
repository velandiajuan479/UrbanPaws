<?php

require_once __DIR__ . '/cserbase.php';
require_once __DIR__ . '/../../models/modmserv/mserpas.php';
require_once __DIR__ . '/../../models/modmserv/msernotif.php';

$iduser = servRequireLogin();

if (!servIsAdmin($iduser)) {
    servFlash('danger', 'La administración de servicios y multas es para el perfil Admin.');
    servRedirect(servIsPaseador($iduser) ? 14 : 15);
}

$ope = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : null;
$datAll = [];
$datMul = [];
$errorServicio = null;

$mserpas = new mServPas();
servExpirarSolicitudes();

if ($ope === 'cancelar') {
    $idpas = isset($_POST['idpas']) ? (int) $_POST['idpas'] : 0;

    if (!servIsPost() || !servCsrfValid()) {
        $errorServicio = 'No se pudo validar la cancelación. Recarga la página e inténtalo de nuevo.';
    } elseif ($idpas <= 0) {
        $errorServicio = 'El paseo indicado no es válido.';
    } else {
        $mserpas->setIdpas($idpas);
        $paseo = $mserpas->getOne();

        if (!$paseo) {
            $errorServicio = 'El paseo no existe.';
        } elseif (!in_array($paseo['estapas'], ['Solicitado', 'Aceptado'], true)) {
            $errorServicio = 'Este paseo ya no se puede cancelar.';
        } else {
            $motivo = trim((string) ($_POST['motivo'] ?? ''));
            if ($motivo === '') {
                $motivo = 'Cancelado por el administrador.';
            }

            $resultado = $mserpas->cancelar($idpas, $iduser, $motivo, false);

            if ($resultado !== false) {
                $paseo['motivo_cancelacion'] = $motivo;
                mServNotif::cancelacion($paseo, $iduser);
                servFlash('success', 'Paseo cancelado correctamente.');
                servRedirect(16);
            }

            $errorServicio = 'No se pudo cancelar el paseo.';
        }
    }
}

if ($ope === 'mul_save') {
    if (!servIsPost() || !servCsrfValid()) {
        $errorServicio = 'No se pudo validar la multa. Recarga la página e inténtalo de nuevo.';
    } else {
        $iduserSancion = (int) ($_POST['iduser_sancion'] ?? 0);
        $estado = isset($_POST['sancionusr']) ? trim((string) $_POST['sancionusr']) : '';
        $multa = isset($_POST['multausr']) ? $_POST['multausr'] : 0;
        $veto = isset($_POST['vetousr']) ? 1 : 0;

        if ($iduserSancion <= 0) {
            $errorServicio = 'El usuario indicado no es válido.';
        } elseif ($mserpas->actualizarSancion($iduserSancion, $estado, $multa, $veto)) {
            servFlash('success', 'Sanción actualizada correctamente.');
            servRedirect(16, [], 'multas');
        } else {
            $errorServicio = 'No se pudo actualizar la sanción.';
        }
    }
}

$datAll = $mserpas->getAll();
$datMul = $mserpas->getSanciones();
$flash = servTakeFlash();
?>
