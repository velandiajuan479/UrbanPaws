<?php require_once __DIR__ . '/../../controllers/modcserv/cserserps.php'; ?>

<section class="container mb-5">
    <section style="padding: 3rem 0 2rem;">
        <div class="section-title">
            <i class="fa-solid fa-list-check fa-lg"></i>Solicitudes de paseo
        </div>

        <?= servRenderFlash($flash); ?>
        <?php if ($errorSolicitud) { ?>
            <div class="alert alert-danger"><?= servH($errorSolicitud) ?></div>
        <?php } ?>
    </section>

    <section>
        <ul class="nav nav-pills gap-2 mb-3">
            <li class="nav-item">
                <a class="nav-link <?= $vista === 'solicitudes' ? 'active' : '' ?>" href="home.php?pg=14&amp;vista=solicitudes">
                    Solicitudes <span class="badge bg-light text-dark"><?= (int) $conteos['solicitudes'] ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $vista === 'agenda' ? 'active' : '' ?>" href="home.php?pg=14&amp;vista=agenda">
                    Agenda <span class="badge bg-light text-dark"><?= (int) $conteos['agenda'] ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $vista === 'historial' ? 'active' : '' ?>" href="home.php?pg=14&amp;vista=historial">
                    Historial <span class="badge bg-light text-dark"><?= (int) $conteos['historial'] ?></span>
                </a>
            </li>
        </ul>

        <div class="card col-12 p-3">
            <?php if (!empty($datAll)) { ?>
            <div class="table-responsive">
                <table id="mitabla" class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Ruta</th>
                            <th>Dirección</th>
                            <th>Cliente</th>
                            <th>Mascota</th>
                            <th>Fecha y hora</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($datAll as $dt) { ?>
                        <?php
                        $estado = servPaseoEstadoNormalizado($dt['estapas']);
                        $puedeFinalizar = !empty($dt['fin_programado']) && strtotime($dt['fin_programado']) <= time();
                        ?>
                        <tr>
                            <td>
                                <strong><?= servH($dt['nomrut']) ?></strong>
                                <?php if (!empty($dt['cancelacion_tardia'])) { ?>
                                    <div><span class="badge bg-warning text-dark">Cancelación tardía</span></div>
                                <?php } ?>
                            </td>
                            <td>
                                <?= servH($dt['direccion'] ?: 'Sin dirección') ?>
                                <?php if (!empty($dt['referencia'])) { ?>
                                    <div class="small text-muted"><?= servH($dt['referencia']) ?></div>
                                <?php } ?>
                            </td>
                            <td><?= servH(trim(($dt['prinom'] ?? '') . ' ' . ($dt['priapel'] ?? ''))) ?></td>
                            <td><?= servH($dt['nommasc'] ?: '—') ?></td>
                            <td>
                                <?= servH($dt['inicio_fmt'] ?: '—') ?>
                                <?php if (!empty($dt['fin_fmt'])) { ?>
                                    <div class="small text-muted">Hasta <?= servH($dt['fin_fmt']) ?></div>
                                <?php } ?>
                            </td>
                            <td><?= servPrice($dt['precio']) ?></td>
                            <td><?= servBadge($estado) ?></td>
                            <td>
                                <?php if ($estado === 'Solicitado') { ?>
                                    <form action="home.php?pg=14&amp;vista=<?= servH($vista) ?>&amp;ope=aceptar" method="POST" class="d-inline">
                                        <?= servCsrfField() ?>
                                        <input type="hidden" name="idpas" value="<?= (int) $dt['idpas'] ?>">
                                        <button type="submit" class="btn btn-success btn-sm">Aceptar</button>
                                    </form>
                                    <form action="home.php?pg=14&amp;vista=<?= servH($vista) ?>&amp;ope=rechazar" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Rechazar la solicitud?');">
                                        <?= servCsrfField() ?>
                                        <input type="hidden" name="idpas" value="<?= (int) $dt['idpas'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm">Rechazar</button>
                                    </form>
                                <?php } elseif ($estado === 'Aceptado' && $puedeFinalizar) { ?>
                                    <form action="home.php?pg=14&amp;vista=<?= servH($vista) ?>&amp;ope=finalizar" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Marcar este paseo como finalizado?');">
                                        <?= servCsrfField() ?>
                                        <input type="hidden" name="idpas" value="<?= (int) $dt['idpas'] ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">Finalizar</button>
                                    </form>
                                <?php } elseif ($estado === 'Aceptado') { ?>
                                    <span class="badge bg-info text-dark">Programado</span>
                                <?php } else { ?>
                                    —
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php } else { ?>
                <div class="alert alert-info mb-0">
                    <?php if ($vista === 'solicitudes') { ?>
                        No hay solicitudes pendientes.
                    <?php } elseif ($vista === 'agenda') { ?>
                        No hay paseos aceptados en tu agenda.
                    <?php } else { ?>
                        Todavía no hay paseos en tu historial.
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>
</section>
