<?php
require_once '../models/helpers.php';
require_once '../models/musuval.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

$dest = '../home.php?pg=6';   // Validación de paseadores: misma vista para paseador y administrador
$val  = new mUsuVal();

// ---------- VER EL PDF (llega por GET: cusuval.php?ope=ver&id=5) ----------
// Solo lo ve su dueño o un administrador.
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['ope'] ?? '') === 'ver') {
    if (empty($_SESSION['iduser'])) { http_response_code(401); exit('Debes iniciar sesión.'); }

    $reg = $val->getOne((int) ($_GET['id'] ?? 0));
    if (!$reg) { http_response_code(404); exit('Certificado no encontrado.'); }

    $yo = (int) $_SESSION['iduser'];
    if ((int) $reg['iduser'] !== $yo && !$val->esAdmin($yo)) {
        http_response_code(403); exit('No tienes permiso para ver este certificado.');
    }

    if (!preg_match('/^cert_\d+_[a-f0-9]{24}\.pdf$/', $reg['archivo'])) { http_response_code(404); exit('Archivo no válido.'); }
    $ruta = __DIR__ . '/../uploads/certificados/' . $reg['archivo'];
    if (!is_file($ruta)) { http_response_code(404); exit('El archivo ya no está disponible.'); }

    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="certificado-antecedentes.pdf"');
    header('Content-Length: ' . filesize($ruta));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');
    readfile($ruta);
    exit();
}

// ---------- ACCIONES POR POST: exige sesión, método POST y token ----------
up_controller_guard($dest);

const CERT_MAX_BYTES = 5242880;   // 5 MB

$ope    = $_POST['ope'] ?? '';
$iduser = (int) $_SESSION['iduser'];

// ---------- El paseador sube su certificado ----------
if ($ope === 'subir') {
    if (!$val->esPaseador($iduser)) { header('Location: ' . $dest . '&err=noespaseador'); exit(); }

    $ult = $val->getUltimo($iduser);
    if ($ult && $ult['estcert'] === 'en_validacion') { header('Location: ' . $dest . '&err=enrevision'); exit(); }
    if ($ult && $ult['estcert'] === 'aprobado')      { header('Location: ' . $dest . '&err=yaaprobado'); exit(); }

    $f = $_FILES['certificado'] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) { header('Location: ' . $dest . '&err=sinarchivo'); exit(); }
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) { header('Location: ' . $dest . '&err=grande'); exit(); }
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) { header('Location: ' . $dest . '&err=general'); exit(); }
    if ($f['size'] <= 0)             { header('Location: ' . $dest . '&err=sinarchivo'); exit(); }
    if ($f['size'] > CERT_MAX_BYTES) { header('Location: ' . $dest . '&err=grande'); exit(); }

    // Se comprueba el contenido real, no solo el nombre: extensión .pdf, tipo MIME y cabecera %PDF-
    $ext  = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $mime = class_exists('finfo') ? (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) : 'application/pdf';
    $cab  = (string) file_get_contents($f['tmp_name'], false, null, 0, 5);
    if ($ext !== 'pdf' || $mime !== 'application/pdf' || $cab !== '%PDF-') {
        header('Location: ' . $dest . '&err=formato'); exit();
    }

    // Carpeta privada: nadie puede abrir los PDF escribiendo la URL, solo con ?ope=ver
    $dir = __DIR__ . '/../uploads/certificados';
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) { header('Location: ' . $dest . '&err=general'); exit(); }
    $ht = $dir . '/.htaccess';
    if (!is_file($ht)) {
        @file_put_contents($ht, "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n");
    }

    $guardado = 'cert_' . $iduser . '_' . bin2hex(random_bytes(12)) . '.pdf';
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $guardado)) { header('Location: ' . $dest . '&err=general'); exit(); }

    // El nombre original solo se muestra en pantalla: se limpia y se acorta
    $limpio = preg_replace('/[^\p{L}\p{N}\s._\-()]/u', '', basename($f['name']));
    if (!is_string($limpio) || trim($limpio) === '') { $limpio = 'certificado.pdf'; }
    $limpio = mb_substr(trim($limpio), 0, 150);

    if (!$val->save($iduser, $guardado, $limpio)) {
        @unlink($dir . '/' . $guardado);
        header('Location: ' . $dest . '&err=general'); exit();
    }
    header('Location: ' . $dest . '&ok=subido'); exit();
}

// ---------- Aprobar o rechazar ----------
if ($ope === 'aprobar' || $ope === 'rechazar') {

    // Flujo nuevo: el administrador revisa un certificado
    if (isset($_POST['idcert'])) {
        if (!$val->esAdmin($iduser)) { header('Location: ' . $dest . '&err=noadmin'); exit(); }

        $idcert = (int) $_POST['idcert'];
        $obs    = trim($_POST['obs'] ?? '');
        if ($idcert <= 0) { header('Location: ' . $dest . '&err=general'); exit(); }
        if ($ope === 'rechazar' && ($obs === '' || mb_strlen($obs) > 255)) { header('Location: ' . $dest . '&err=motivo'); exit(); }

        $res = $val->revisar($idcert, $ope === 'aprobar' ? 'aprobado' : 'rechazado', $ope === 'rechazar' ? $obs : null, $iduser);
        header('Location: ' . $dest . ($res ? '&ok=' . ($ope === 'aprobar' ? 'aprobado' : 'rechazado') : '&err=nopendiente'));
        exit();
    }

    // Flujo anterior (cambio del estado de la cuenta). Se quita en el paso 4.
        // Flujo anterior (cambio del estado de la cuenta). Solo administradores.
    $idpas = (int) ($_POST['iduser'] ?? 0);
    if ($idpas > 0) {
        if (!$val->esAdmin($iduser)) { header('Location: ' . $dest . '&err=noadmin'); exit(); }
        $res = $val->validar($idpas, $ope === 'aprobar' ? 1 : 2);
        header('Location: ' . $dest . ($res ? '&ok=' . ($ope === 'aprobar' ? 'aprobado' : 'rechazado') : '&err=nopendiente'));
        exit();
    }
}

header('Location: ' . $dest);
exit();