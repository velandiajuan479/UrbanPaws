<?php
require_once 'models/helpers.php';
require_once 'models/musuval.php';

$val       = new mUsuVal();
$iduser    = (int) ($_SESSION['iduser'] ?? 0);
$esPas     = $val->esPaseador($iduser);
$solicitud = $val->getSolicitudUsuario($iduser);
$estado    = $solicitud['estcert'] ?? '';

$okMsgs  = ['enviada' => 'Solicitud enviada. Un administrador revisará tu certificado.'];
$errMsgs = [
    'yaespaseador' => 'Tu cuenta ya tiene el perfil de paseador.',
    'enrevision'   => 'Ya tienes una solicitud en revisión.',
    'guardar'      => 'No fue posible registrar tu solicitud. Inténtalo de nuevo.',
];
$ok  = $okMsgs[$_GET['ok'] ?? ''] ?? null;
$err = $errMsgs[$_GET['err'] ?? ''] ?? (isset($_GET['msg']) ? (string) $_GET['msg'] : null);
?>
<div class="page-heading">
    <div>
        <span class="eyebrow">Paseadores</span>
        <h1>Quiero ser paseador</h1>
        <p>Sube tu certificado de antecedentes. Un administrador lo validará antes de activar tu perfil de paseador.</p>
    </div>
</div>

<?php if ($ok) { ?><div class="alert alert-success" role="status"><?= up_e($ok) ?></div><?php } ?>
<?php if ($err) { ?><div class="alert alert-warning" role="alert"><?= up_e($err) ?></div><?php } ?>

<div class="card card-form">
    <?php if ($esPas) { ?>
        <h5 class="mb-2"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Ya eres paseador</h5>
        <p class="mb-3">Tu perfil de paseador está activo.</p>
        <a class="btn btn-primary" href="home.php?pg=1">Ir al inicio</a>
    <?php } elseif ($estado === 'en_validacion') { ?>
        <h5 class="mb-2"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i> Solicitud en revisión</h5>
        <p class="mb-1">Enviaste <strong><?= up_e($solicitud['nomorig']) ?></strong> el <?= up_e($solicitud['fecsub']) ?>.</p>
        <p class="mb-0 text-muted">Un administrador la revisará pronto.</p>
    <?php } else { ?>
        <?php if ($estado === 'rechazado') { ?>
            <div class="alert alert-danger" role="alert">
                Tu solicitud anterior fue rechazada<?= !empty($solicitud['obsrev']) ? ': ' . up_e($solicitud['obsrev']) : '.' ?>
                Puedes enviar un nuevo certificado.
            </div>
        <?php } ?>
        <h5 class="mb-3"><i class="fa-solid fa-id-card-clip" aria-hidden="true"></i> Registro de paseador</h5>
        <form action="controllers/cusuquiero.php" method="post" enctype="multipart/form-data">
            <?= up_csrf_field() ?>
            <div class="mb-3">
                <label for="certificado" class="form-label">Certificado de antecedentes</label>
                <input type="file" class="form-control" id="certificado" name="certificado"
                       accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" required>
                <div class="form-text">PDF, JPG o PNG. Máximo 5 MB.</div>
            </div>
            <button type="submit" class="btn btn-accent shadow-sm">
                <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Enviar solicitud
            </button>
        </form>
    <?php } ?>
</div>