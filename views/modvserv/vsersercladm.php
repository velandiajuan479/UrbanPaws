<?php require_once __DIR__ . '/../../controllers/modcserv/csersercladm.php'; ?>

<section class="container mb-5">
    <section style="padding: 3rem 0 2rem;">
        <div class="section-title">
            <i class="fa-solid fa-route fa-lg"></i>Multas
        </div>

        <?= servRenderFlash($flash); ?>
        <?php if ($errorServicio) { ?>
            <div class="alert alert-danger"><?= servH($errorServicio) ?></div>
        <?php } ?>
    </section>

    <section>
        <?php
// Filtrar solo servicios en estado Solicitado o Aceptado (pending/mora)
$serviciosMulta = [];
if ($datAll) {
    foreach ($datAll as $dt) {
        $est = $dt['estapas'] ?? '';
        if ($est === 'Solicitado' || $est === 'Aceptado') {
            $serviciosMulta[] = $dt;
        }
    }
}
?>
        <?php if (!empty($serviciosMulta)) { ?>
        <span>Servicios pendientes de multa</span>
        <div class="card col-12 p-3">
            <?php if (!empty($serviciosMulta)) { ?>
            <div class="table-responsive">
                <table id="mitabla" class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Ruta</th>
                            <th>Dirección</th>
                            <th>Mascota</th>
                            <th>Cliente</th>
                            <th>Paseador</th>
                            <th>Fecha y hora</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Multar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($serviciosMulta as $dt) { ?>
                        <?php $estado = servPaseoEstadoNormalizado($dt['estapas']); ?>
                        <tr>
                            <td><strong><?= servH($dt['nomrut']) ?></strong></td>
                            <td><?= servH($dt['direccion'] ?: 'Sin dirección') ?></td>
                            <td><?= servH($dt['nommasc'] ?: '—') ?></td>
                            <td><?= servH(trim(($dt['prinom'] ?? '') . ' ' . ($dt['priapel'] ?? ''))) ?: '—' ?></td>
                            <td><?= servH(trim(($dt['prinomps'] ?? '') . ' ' . ($dt['priapelps'] ?? ''))) ?: '—' ?></td>
                            <td><?= servH($dt['inicio_fmt'] ?: '—') ?><?php if (!empty($dt['fin_fmt'])) { ?><div class="small text-muted">Hasta <?= servH($dt['fin_fmt']) ?></div><?php } ?></td>
                            <td><?= servPrice($dt['precio']) ?></td>
                            <td><?= servBadge($estado) ?></td>
                            <td>
                                <form action="home.php?pg=16&ope=multar" method="POST" class="d-inline">
                                    <?= servCsrfField() ?>
                                    <input type="hidden" name="idpas" value="<?= (int) $dt['idpas'] ?>">
                                    <textarea name="motivo" class="form-control form-control-sm" rows="2" placeholder="Motivo de la multa"></textarea>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Multar</button>
                                </form>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
                <div class="alert alert-info mb-0">No hay servicios con estado Pendiente/Mora para multar.</div>
            <?php } ?>
        </div>
        <?php } else { ?>
            <div class="alert alert-info mb-0">No hay servicios registrados.</div>
        <?php } ?>
    </section>

    <?php include __DIR__ . '/vsermul.php'; ?>
</section>