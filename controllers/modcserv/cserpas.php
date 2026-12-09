<?php

require_once __DIR__ . '/cserbase.php';
require_once __DIR__ . '/../../models/modmserv/mserrut.php';
require_once __DIR__ . '/../../models/modmserv/mserpas.php';
require_once __DIR__ . '/../../models/modmserv/msernotif.php';
require_once __DIR__ . '/../../models/mcofval.php';
require_once __DIR__ . '/../../models/musupef.php';
require_once __DIR__ . '/../../models/musuubi.php';

$iduser = servRequireLogin();

if (!servIsCliente($iduser)) {
    servFlash('danger', 'Agendar un paseo es una acción del perfil Cliente.');
    servRedirect(servIsPaseador($iduser) ? 14 : (servIsAdmin($iduser) ? 12 : 1));
}

$idrut = isset($_REQUEST['idrut']) ? (int) $_REQUEST['idrut'] : 0;
$ope = isset($_REQUEST['ope']) ? $_REQUEST['ope'] : null;

$mserrut = new mServRut();
$mserpas = new mServPas();
servExpirarSolicitudes();
$dtRut = null;
$dtCli = null;
$dtUbi = null;
$errores = [];
$form = [];
$flash = servTakeFlash();

if ($idrut > 0) {
    $mserrut->setIdrut($idrut);
    $dtRut = $mserrut->getOne();
}

if (!$dtRut) {
    servFlash('info', 'Selecciona una ruta disponible para agendar un paseo.');
    servRedirect(11);
}

$musupef = new mUsuPef();
$musuubi = new mUsuUbi();
$musupef->setIduser($iduser);
$dtCli = $musupef->getOne();
if ($dtCli && !empty($dtCli['idubi'])) {
    $dtUbi = $musuubi->getOne((int) $dtCli['idubi']);
}

$mcofval = new mCofVal();
$mcofval->setIddom(5);
$datServ = $mcofval->getByDom();

if ($ope === 'save') {
    // Usar obligatoriamente los valores de la ruta; ignorar POST de fecha/hora/tipo.
    $fecha = date('Y-m-d', strtotime('+1 day')); // mañana
    $horaInicio = $dtRut['horaini_fmt'];
    $horaFin = $dtRut['horafin_fmt'];
    $servtipo = $dtRut['servtipo'] ?? 'Individual';
    $descserv = trim((string) ($_POST['descserv'] ?? ''));
    $idmasc = (int) ($_POST['idmasc'] ?? 0);

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
        $errores[] = 'La fecha no es válida.';
    } else {
        [$anio, $mes, $dia] = array_map('intval', explode('-', $fecha));
        if (!checkdate($mes, $dia, $anio)) {
            $errores[] = 'La fecha no es válida.';
        }
    }

    if ($idmasc <= 0) {
        $errores[] = 'Selecciona una mascota.';
    } elseif (!$mserpas->mascotaPertenece($idmasc, $iduser)) {
        $errores[] = 'La mascota seleccionada no pertenece a tu cuenta.';
    }

    // Construir las fechas de inicio y fin usando los horarios de la ruta.
    $inicio = $fecha . ' ' . $horaInicio . ':00';
    $fin = $fecha . ' ' . $horaFin . ':00';

    if (strtotime($inicio) < time() + 86400) {
        $errores[] = 'El paseo debe agendarse con al menos 24 horas de antelación.';
    }

    if ($dtUbi && is_numeric($dtUbi['latubi']) && is_numeric($dtUbi['lngubi'])
        && is_numeric($dtRut['lat_ini']) && is_numeric($dtRut['lng_ini'])
        && servDistanciaKm($dtUbi['latubi'], $dtUbi['lngubi'], $dtRut['lat_ini'], $dtRut['lng_ini']) > 10) {
        $errores[] = 'La ruta seleccionada está fuera de tu zona de cobertura (10 km).';
    }

    if (!$errores) {
        $mserpas->setEstapas('Solicitado');
        $mserpas->setServtipo($servtipo);
        $mserpas->setInicioProgramado($inicio);
        $mserpas->setFinProgramado($fin);
        $mserpas->setIdmasc($idmasc);
        $mserpas->setIdrut($idrut);
        $mserpas->setIduser($iduser);
        $mserpas->setDescserv($descserv);
        $mserpas->setIdpaseador((int) $dtRut['iduser']);
        $mserpas->setPrecioPactado($dtRut['precioini']);
        $mserpas->setDireccionPactada($dtRut['direccion_rut']);
        $mserpas->setReferenciaPactada($dtRut['referencia_rut']);

        $idpas = $mserpas->save();

        if ($idpas) {
            $mserpas->setIdpas((int) $idpas);
            $paseoNuevo = $mserpas->getOne();
            if ($paseoNuevo) {
                mServNotif::solicitud($paseoNuevo);
            }
            servFlash('success', 'Paseo solicitado correctamente. El paseador debe aceptarlo.');
            servRedirect(15);
        }

        $errores[] = 'No se pudo guardar la solicitud de paseo.';
    }
}

if (!$form) {
    $form = [
        'fecha' => date('Y-m-d', strtotime('+1 day')),
        'hora_inicio' => $dtRut ? $dtRut['horaini_fmt'] : '',
        'hora_fin' => $dtRut ? $dtRut['horafin_fmt'] : '',
        'idmasc' => '',
        'servtipo' => $dtRut ? ($dtRut['servtipo'] ?? 'Individual') : 'Individual',
        'descserv' => '',
    ];
}

$mserpas->setIduser($iduser);
$datMas = $mserpas->getMascotasByUser();