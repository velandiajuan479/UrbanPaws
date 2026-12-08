<?php
require_once 'models/helpers.php';
require_once 'models/musuval.php';

$iduser     = (int) ($_SESSION['iduser'] ?? 0);
$val        = new mUsuVal();
$esAdmin    = $val->esAdmin($iduser);
$esPaseador = $val->esPaseador($iduser);

// --- Datos del paseador (su propio certificado) ---
$ult        = $esPaseador ? $val->getUltimo($iduser) : false;
$estado     = $ult ? $ult['estcert'] : 'ninguno';
$puedeSubir = ($estado === 'ninguno' || $estado === 'rechazado');

// --- Datos del administrador (certificados de todos) ---
$datAll = $esAdmin ? $val->getParaRevisar() : [];

$fmt = function ($f) { return $f ? date('d/m/Y H:i', strtotime($f)) : ''; };

$okMsgs = [
    'subido'    => 'Tu certificado se subió correctamente. Un administrador lo revisará pronto.',
    'aprobado'  => 'Certificado aprobado.',
    'rechazado' => 'Certificado rechazado. El paseador verá el motivo.',
];
$errMsgs = [
    'sinarchivo'   => 'Selecciona el archivo PDF de tu certificado.',
    'grande'       => 'El archivo supera el tamaño máximo permitido (5 MB).',
    'formato'      => 'El archivo debe ser un PDF válido.',
    'enrevision'   => 'Ya tienes un certificado en validación. Espera la respuesta del administrador.',
    'yaaprobado'   => 'Tu certificado ya fue aprobado, no necesitas subir otro.',
    'noespaseador' => 'Subir el certificado es solo para cuentas con perfil de paseador.',
    'motivo'       => 'Escribe el motivo del rechazo (máximo 255 caracteres).',
    'nopendiente'  => 'Ese certificado ya no está pendiente de validación.',
    'noadmin'      => 'Solo un administrador puede validar certificados.',
    'general'      => 'No se pudo completar la acción. Inténtalo de nuevo.',
];
$ok  = $okMsgs[$_GET['ok'] ?? ''] ?? null;
$err = $errMsgs[$_GET['err'] ?? ''] ?? null;

$estados = [
    'en_validacion' => ['En validación', 'bg-warning'],
    'aprobado'      => ['Aprobado', 'bg-success'],
    'rechazado'     => ['Rechazado', 'bg-danger'],
];
?>
<div class="page-heading">
    <div>
        <span class="eyebrow"><?= $esAdmin ? 'Administración' : 'Paseador' ?></span>
        <h1>Validación de paseadores</h1>
        <p><?= $esAdmin
            ? 'Revisa el certificado de antecedentes de cada paseador y apruébalo o recházalo con un motivo.'
            : 'Sube tu certificado de antecedentes judiciales de la Policía Nacional para que un administrador lo valide.' ?></p>
    </div>
</div>

<?php if ($ok) { ?><div class="alert alert-success" role="status"><?= up_e($ok) ?></div><?php } ?>
<?php if ($err) { ?><div class="alert alert-danger" role="alert"><?= up_e($err) ?></div><?php } ?>

<?php if (!$esAdmin && !$esPaseador) { ?>
    <div class="alert alert-info" role="status">Esta página es para paseadores (suben su certificado) y administradores (lo validan).</div>
<?php } ?>

<?php /* =================== VISTA DEL PASEADOR =================== */ ?>
<?php if ($esPaseador) { ?>
<div class="card card-form p-4">
    <h4 class="section-title">
        <i class="fa-solid fa-file-shield" aria-hidden="true"></i>
        Estado de tu certificado
    </h4>

    <?php if ($estado === 'ninguno') { ?>
        <p class="mb-0"><span class="badge bg-secondary">Sin certificado</span>
            Aún no has subido tu certificado de antecedentes.</p>
    <?php } elseif ($estado === 'en_validacion') { ?>
        <p class="mb-0"><span class="badge bg-warning">En validación</span>
            Lo subiste el <?= up_e($fmt($ult['fecsub'])) ?>. Un administrador lo está revisando.</p>
    <?php } elseif ($estado === 'aprobado') { ?>
        <p class="mb-0"><span class="badge bg-success">Aprobado</span>
            Fue aprobado el <?= up_e($fmt($ult['fecrev'])) ?>.</p>
    <?php } else { ?>
        <p class="mb-2"><span class="badge bg-danger">Rechazado</span>
            Fue rechazado el <?= up_e($fmt($ult['fecrev'])) ?>.</p>
        <p class="mb-2"><strong>Motivo:</strong> <?= up_e($ult['obsrev']) ?></p>
        <p class="mb-0">Sube un certificado nuevo con el formulario de abajo.</p>
    <?php } ?>

    <?php if ($ult) { ?>
        <div class="mt-3">
            <a class="btn btn-outline-secondary" href="controllers/cusuval.php?ope=ver&amp;id=<?= (int) $ult['idcert'] ?>" target="_blank" rel="noopener">
                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>Ver el certificado que subí
            </a>
            <small class="text-muted ms-2"><?= up_e($ult['nomorig']) ?></small>
        </div>
    <?php } ?>
</div>

<?php if ($puedeSubir) { ?>
<div class="card card-form mt-4 p-4">
    <h4 class="section-title">
        <i class="fa-solid fa-upload" aria-hidden="true"></i>
        <?= $estado === 'rechazado' ? 'Subir un certificado nuevo' : 'Subir certificado' ?>
    </h4>

    <form action="controllers/cusuval.php" method="post" enctype="multipart/form-data" class="row g-3">
        <?= up_csrf_field() ?>
        <input type="hidden" name="ope" value="subir">

        <div class="col-md-8">
            <label for="certificado" class="form-label"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i>Archivo PDF</label>
            <input type="file" class="form-control" name="certificado" id="certificado"
                   accept="application/pdf,.pdf" aria-describedby="ayudaCert" required>
            <div id="ayudaCert" class="form-text">Solo PDF, máximo 5 MB. Debe ser el certificado tal como lo descargas de la Policía.</div>
        </div>

        <div class="col-12 mt-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-upload" aria-hidden="true"></i>Subir certificado
            </button>
        </div>
    </form>
</div>
<?php } ?>
<?php } ?>

<?php /* =================== VISTA DEL ADMINISTRADOR =================== */ ?>
<?php if ($esAdmin) { ?>
<div class="card card-form <?= $esPaseador ? 'mt-4' : '' ?>">
    <h5 class="mb-3">
        <i class="fa-solid fa-user-check" aria-hidden="true"></i>
        Certificados de antecedentes
    </h5>

    <div data-card-table data-card-sort-label="Paseador" data-card-filters
         data-card-filter-all-label="Todos" data-card-filter-active-label="En validación" data-card-filter-inactive-label="Revisados">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xxl-4 g-3" data-card-list>
            <?php if ($datAll) { foreach ($datAll as $dt) {
                $nombre = trim($dt['prinom'] . ' ' . $dt['seconom'] . ' ' . $dt['priapel']);
                $est    = $dt['estcert'];
                $pend   = ($est === 'en_validacion');
                $etq    = $estados[$est] ?? ['Desconocido', 'bg-secondary'];
                $id     = (int) $dt['idcert'];
            ?>
                <div class="col" data-card-item data-card-status="<?= $pend ? 'active' : 'inactive' ?>" data-card-sort="<?= up_e($nombre) ?>">
                    <article class="card h-100">
                        <div class="card-body p-2 p-sm-3">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <h6 class="card-title mb-0"><?= up_e($nombre) ?></h6>
                                <span class="badge <?= up_e($etq[1]) ?> text-nowrap"><?= up_e($etq[0]) ?></span>
                            </div>
                            <dl class="row mb-0 small">
                                <dt class="col-4">Documento</dt>
                                <dd class="col-8"><?= up_e($dt['docu']) ?></dd>
                                <dt class="col-4">Correo</dt>
                                <dd class="col-8 text-break"><?= up_e($dt['emailu']) ?></dd>
                                <dt class="col-4">Teléfono</dt>
                                <dd class="col-8"><?= up_e($dt['teleu'] ?: '—') ?></dd>
                                <dt class="col-4">Subido</dt>
                                <dd class="col-8"><?= up_e($fmt($dt['fecsub'])) ?></dd>
                                <dt class="col-4">Archivo</dt>
                                <dd class="col-8 text-break"><?= up_e($dt['nomorig']) ?></dd>
                                <?php if (!$pend) { ?>
                                    <dt class="col-4">Revisado</dt>
                                    <dd class="col-8"><?= up_e($fmt($dt['fecrev'])) ?></dd>
                                <?php } ?>
                                <?php if ($est === 'rechazado' && $dt['obsrev']) { ?>
                                    <dt class="col-4">Motivo</dt>
                                    <dd class="col-8 text-break"><?= up_e($dt['obsrev']) ?></dd>
                                <?php } ?>
                            </dl>
                        </div>
                        <div class="card-footer border-0 pt-0 pb-3 px-3">
                            <hr class="mt-0 mb-3 text-muted opacity-25">
                            <div class="d-grid mb-2">
                                <a href="controllers/cusuval.php?ope=ver&amp;id=<?= $id ?>" target="_blank" rel="noopener"
                                   class="btn btn-outline-secondary shadow-sm" aria-label="Ver el certificado de <?= up_e($nombre) ?>">
                                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Ver certificado
                                </a>
                            </div>
                            <?php if ($pend) { ?>
                            <form action="controllers/cusuval.php" method="post" class="m-0">
                                <?= up_csrf_field() ?>
                                <input type="hidden" name="idcert" value="<?= $id ?>">
                                <input type="text" name="obs" class="form-control mb-2" maxlength="255" required
                                       placeholder="Motivo (obligatorio para rechazar)" aria-label="Motivo del rechazo de <?= up_e($nombre) ?>">
                                <div class="d-flex gap-2">
                                    <button type="submit" name="ope" value="aprobar" formnovalidate class="btn btn-accent shadow-sm flex-fill"
                                            onclick="return confirm('¿Aprobar este certificado?');" aria-label="Aprobar a <?= up_e($nombre) ?>">
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Aprobar
                                    </button>
                                    <button type="submit" name="ope" value="rechazar" class="btn btn-outline-secondary shadow-sm flex-fill"
                                            aria-label="Rechazar a <?= up_e($nombre) ?>">
                                        <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> Rechazar
                                    </button>
                                </div>
                            </form>
                            <?php } ?>
                        </div>
                    </article>
                </div>
            <?php }} else { ?>
                <div class="col-12 text-muted">Todavía no hay paseadores con certificado subido.</div>
            <?php } ?>
        </div>
    </div>
</div>
<?php } ?>