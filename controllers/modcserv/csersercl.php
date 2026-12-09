<?php

require_once __DIR__ . '/cserbase.php';
require_once __DIR__ . '/../../models/modmserv/mserpas.php';
require_once __DIR__ . '/../../models/modmserv/msernotif.php';

$iduser = servRequireLogin();

if (!servIsCliente($iduser)) {
    servFlash('danger', 'El historial de servicios es para el perfil Cliente.');
    servRedirect(servIsAdmin($iduser) ? 16 : 14);
}

$ope = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : null;
$datAll = [];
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
        } elseif ((int) $paseo['iduser'] !== $iduser) {
            $errorServicio = 'No tienes permiso para cancelar este paseo.';
        } elseif (!in_array($paseo['estapas'], ['Solicitado', 'Aceptado'], true)) {
            $errorServicio = 'Este paseo ya no se puede cancelar.';
        } else {
            $motivo = trim((string) ($_POST['motivo'] ?? ''));
            if ($motivo === '') {
                $motivo = 'Cancelado por el cliente.';
            }

            $resultado = $mserpas->cancelar($idpas, $iduser, $motivo, true);

            if ($resultado !== false) {
                $paseo['motivo_cancelacion'] = $motivo;
                mServNotif::cancelacion($paseo, $iduser);

                if ($resultado['sancion'] === 'Pendiente') {
                    servFlash('warning', 'Paseo cancelado. Se registró una multa automática pendiente de revisión por el administrador.');
                } elseif ($resultado['tardia']) {
                    servFlash('warning', 'Paseo cancelado con menos de 12 horas de antelación. Se registró una advertencia.');
                } else {
                    servFlash('success', 'Paseo cancelado correctamente.');
                }
                servRedirect(15);
            }

            $errorServicio = 'No se pudo cancelar el paseo.';
        }
    }
}

$mserpas->setIduser($iduser);
$datAll = $mserpas->getByCliente();
$flash = servTakeFlash();
?>
