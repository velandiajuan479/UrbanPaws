<?php

require_once __DIR__ . '/cserbase.php';
require_once __DIR__ . '/../../models/modmserv/mserpas.php';
require_once __DIR__ . '/../../models/modmserv/msernotif.php';

$iduser = servRequireLogin();
$esPaseador = servIsPaseador($iduser);

if (!$esPaseador) {
    servFlash('danger', 'Las solicitudes de paseo son para el perfil Paseador.');
    servRedirect(servIsAdmin($iduser) ? 12 : 11);
}

$vista = isset($_GET['vista']) ? (string) $_GET['vista'] : 'solicitudes';
if (!in_array($vista, ['solicitudes', 'agenda', 'historial'], true)) {
    $vista = 'solicitudes';
}

$ope = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : null;
$idpas = isset($_POST['idpas']) ? (int) $_POST['idpas'] : 0;
$errorSolicitud = null;
$datAll = [];

$mserpas = new mServPas();
servExpirarSolicitudes();

if (in_array($ope, ['aceptar', 'rechazar', 'finalizar'], true)) {
    if (!servIsPost() || !servCsrfValid()) {
        $errorSolicitud = 'No se pudo validar la acción. Recarga la página e inténtalo de nuevo.';
    } elseif ($idpas <= 0) {
        $errorSolicitud = 'La solicitud indicada no es válida.';
    } else {
        $mserpas->setIdpas($idpas);
        $paseo = $mserpas->getOne();

        if (!$paseo) {
            $errorSolicitud = 'La solicitud no existe.';
        } elseif ((int) $paseo['idpaseador_real'] !== $iduser) {
            $errorSolicitud = 'No tienes permiso para responder esta solicitud.';
        } elseif (($ope === 'aceptar' || $ope === 'rechazar') && $paseo['estapas'] !== 'Solicitado') {
            $errorSolicitud = 'Solo se pueden responder solicitudes en estado Solicitado.';
        } elseif ($ope === 'finalizar' && $paseo['estapas'] !== 'Aceptado') {
            $errorSolicitud = 'Solo se pueden finalizar paseos aceptados.';
        } elseif ($ope === 'finalizar' && (!empty($paseo['fin_programado']) && strtotime($paseo['fin_programado']) > time())) {
            $errorSolicitud = 'Todavía no ha terminado el paseo. Podrás finalizarlo cuando llegue la hora de fin.';
        } elseif ($ope === 'aceptar' && $mserpas->hayCruce((int) $paseo['idpaseador_real'], $paseo['inicio_programado'], $paseo['fin_programado'], $idpas)) {
            $errorSolicitud = 'No se puede aceptar: el paseador ya tiene otro paseo en ese horario.';
        } else {
            $nuevoEstado = 'Aceptado';
            if ($ope === 'rechazar') {
                $nuevoEstado = 'Rechazado';
            } elseif ($ope === 'finalizar') {
                $nuevoEstado = 'Finalizado';
            }

            $mserpas->setIdpas($idpas);
            $mserpas->setEstapas($nuevoEstado);

            if ($mserpas->updEstado()) {
                mServNotif::estado($paseo, $nuevoEstado);
                servFlash('success', $ope === 'aceptar' ? 'Solicitud aceptada.' : ($ope === 'rechazar' ? 'Solicitud rechazada.' : 'Paseo finalizado.'));
                servRedirect(14, ['vista' => $ope === 'aceptar' ? 'agenda' : 'historial']);
            }

            $errorSolicitud = 'No se pudo actualizar la solicitud.';
        }
    }
}

$mserpas->setIduser($iduser);
$todas = $mserpas->getByPaseador();

$conteos = [
    'solicitudes' => 0,
    'agenda' => 0,
    'historial' => 0,
];
$historialEstados = ['Finalizado', 'Rechazado', 'Cancelado', 'Expirado', 'Terminado'];

foreach ($todas as $paseo) {
    $estado = servPaseoEstadoNormalizado($paseo['estapas']);
    if ($estado === 'Solicitado') {
        $conteos['solicitudes']++;
    } elseif ($estado === 'Aceptado') {
        $conteos['agenda']++;
    } elseif (in_array($estado, $historialEstados, true)) {
        $conteos['historial']++;
    }
}

foreach ($todas as $paseo) {
    $estado = servPaseoEstadoNormalizado($paseo['estapas']);
    if ($vista === 'solicitudes' && $estado === 'Solicitado') {
        $datAll[] = $paseo;
    } elseif ($vista === 'agenda' && $estado === 'Aceptado') {
        $datAll[] = $paseo;
    } elseif ($vista === 'historial' && in_array($estado, $historialEstados, true)) {
        $datAll[] = $paseo;
    }
}

$flash = servTakeFlash();
?>
