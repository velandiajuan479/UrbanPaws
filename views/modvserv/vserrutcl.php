<?php require_once __DIR__ . '/../../controllers/modcserv/cserrutcl.php'; ?>

<section class="container mb-5">
    <section style="padding: 3rem 0 2rem;">
        <div class="section-title">
            <i class="fa-solid fa-route fa-lg"></i>Rutas disponibles
        </div>

        <?= servRenderFlash($flash); ?>

        <div class="card p-3">
            <h1 class="h4">Rutas cerca de ti</h1>
            <p class="mb-0">
                <?php if ($modoUbicacion === 'cercanas') { ?>
                    Mostrando rutas activas a menos de <strong><?= (int) $radioKm ?> km</strong>
                    <?php if (!empty($dtUbi['nomubi'])) { ?>
                        de <strong><?= servH($dtUbi['nomubi']) ?></strong>
                    <?php } ?>.
                <?php } elseif ($modoUbicacion === 'zona') { ?>
                    Mostrando rutas activas de tu zona
                    <?php if (!empty($dtUbi['nomubi'])) { ?>
                        <strong><?= servH($dtUbi['nomubi']) ?></strong>
                    <?php } ?>.
                    Configura las coordenadas de tu zona para filtrar por cercanía.
                <?php } elseif ($modoUbicacion === 'todas') { ?>
                    No tienes una zona configurada. Mostrando todas las rutas activas.
                <?php } else { ?>
                    Mostrando todas las rutas activas disponibles.
                <?php } ?>
                Elige una y pulsa <strong>Agendar paseo</strong>.
            </p>
        </div>
    </section>

    <section class="form-grid">
        <section>
            <span>Mapa de rutas cercanas</span>
            <div class="card p-3">
                <?php if (!empty($mapRutas)) { ?>
                    <div class="route-client-map"
                         data-serv-map
                         data-routes-map
                         data-map-id="DEMO_MAP_ID"
                         data-lat="<?= servH($latMap) ?>"
                         data-lng="<?= servH($lngMap) ?>"
                         data-zoom="12"
                         data-cliente-lat="<?= $latCli !== null ? servH($latCli) : '' ?>"
                         data-cliente-lng="<?= $lngCli !== null ? servH($lngCli) : '' ?>"
                         data-cliente-nombre="<?= servH($dtUbi['nomubi'] ?? 'Tu ubicación') ?>"
                         data-routes="<?= servH(json_encode($mapRutas, JSON_UNESCAPED_SLASHES)) ?>"></div>
                <?php } else { ?>
                    <div class="alert alert-info mb-0">No hay rutas activas cercanas para mostrar en el mapa.</div>
                <?php } ?>
            </div>
        </section>

        <section>
            <span>Rutas disponibles</span>
            <div class="card col-12 p-3">
                <?php if (!empty($datAll)) { ?>
                <div class="table-responsive">
                    <table id="mitabla" class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Ruta</th>
                                <th>Paseador</th>
                                <th>Recorrido</th>
                                <th>Distancia</th>
                                <th>Horario</th>
                                <th>Precio</th>
                                <th>Agendar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datAll as $dt) { ?>
                            <tr>
                                <td>
                                    <strong><?= servH($dt['nomrut']) ?></strong>
                                    <div class="small text-muted"><?= servH($dt['nomubi'] ?: 'Sin zona') ?></div>
                                </td>
                                <td>
                                    <?php if (!empty($dt['foto'])) { ?>
                                        <img src="<?= servH($dt['foto']) ?>" height="30" class="rounded-circle me-1" alt="">
                                    <?php } else { ?>
                                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                                    <?php } ?>
                                    <?= servH(trim(($dt['prinom'] ?? '') . ' ' . ($dt['priapel'] ?? ''))) ?>
                                </td>
                                <td>
                                    <div><strong>A:</strong> <?= servH($dt['direccion_rut'] ?: 'Sin dirección') ?></div>
                                    <div><strong>B:</strong> <?= servH($dt['direccion_fin'] ?: 'Sin dirección') ?></div>
                                    <?php if (!empty($dt['referencia_rut']) || !empty($dt['referencia_fin'])) { ?>
                                        <div class="small text-muted">
                                            <?= servH($dt['referencia_rut'] ?: '') ?>
                                            <?= !empty($dt['referencia_rut']) && !empty($dt['referencia_fin']) ? ' · ' : '' ?>
                                            <?= servH($dt['referencia_fin'] ?: '') ?>
                                        </div>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php if (isset($dt['distancia_cliente_km'])) { ?>
                                        <?= servH(number_format((float) $dt['distancia_cliente_km'], 1, ',', '.')) ?> km
                                    <?php } else { ?>
                                        <span class="text-muted">—</span>
                                    <?php } ?>
                                    <div class="small text-muted">
                                        <?= $dt['distrut'] !== null ? servH(number_format((float) $dt['distrut'], 2, ',', '.')) . ' km de ruta' : 'Sin distancia' ?>
                                    </div>
                                </td>
                                <td><?= servH($dt['horaini_fmt']) ?> - <?= servH($dt['horafin_fmt']) ?></td>
                                <td><?= servPrice($dt['precioini']) ?></td>
                                <td>
                                    <a href="home.php?pg=13&amp;idrut=<?= (int) $dt['idrut'] ?>"
                                       class="btn btn-primary btn-sm">
                                        Agendar paseo
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } else { ?>
                    <div class="alert alert-info mb-0">No hay rutas activas disponibles por el momento.</div>
                <?php } ?>
            </div>
        </section>
    </section>
</section>
