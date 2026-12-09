<?php require_once __DIR__ . '/../../controllers/modcserv/cserrutps.php'; ?>

<?php
$routeData = [
    'lat_ini' => array_key_exists('lat_ini', $form) ? $form['lat_ini'] : ($dtOn['lat_ini'] ?? ''),
    'lng_ini' => array_key_exists('lng_ini', $form) ? $form['lng_ini'] : ($dtOn['lng_ini'] ?? ''),
    'lat_fin' => array_key_exists('lat_fin', $form) ? $form['lat_fin'] : ($dtOn['lat_fin'] ?? ''),
    'lng_fin' => array_key_exists('lng_fin', $form) ? $form['lng_fin'] : ($dtOn['lng_fin'] ?? ''),
    'direccion_rut' => array_key_exists('direccion_rut', $form) ? $form['direccion_rut'] : ($dtOn['direccion_rut'] ?? ''),
    'direccion_fin' => array_key_exists('direccion_fin', $form) ? $form['direccion_fin'] : ($dtOn['direccion_fin'] ?? ''),
    'polylinerut' => array_key_exists('polylinerut', $form) ? $form['polylinerut'] : ($dtOn['polylinerut'] ?? ''),
];
$nomrutVal = array_key_exists('nomrut', $form) ? $form['nomrut'] : ($dtOn['nomrut'] ?? '');
$referenciaVal = array_key_exists('referencia_rut', $form) ? $form['referencia_rut'] : ($dtOn['referencia_rut'] ?? '');
$referenciaFinVal = array_key_exists('referencia_fin', $form) ? $form['referencia_fin'] : ($dtOn['referencia_fin'] ?? '');
$distrutVal = array_key_exists('distrut', $form) ? $form['distrut'] : ($dtOn['distrut'] ?? '');
$duracionVal = array_key_exists('duracion_min', $form) ? $form['duracion_min'] : ($dtOn['duracion_min'] ?? '');
$idubiVal = array_key_exists('idubi', $form) ? $form['idubi'] : ($dtOn['idubi'] ?? '');
$precioVal = array_key_exists('precioini', $form) ? $form['precioini'] : ($dtOn['precioini'] ?? '');
$horainiVal = array_key_exists('horaini', $form) ? $form['horaini'] : ($dtOn['horaini_fmt'] ?? '');
$horafinVal = array_key_exists('horafin', $form) ? $form['horafin'] : ($dtOn['horafin_fmt'] ?? '');
$estarutVal = array_key_exists('estarut', $form) ? $form['estarut'] : ($dtOn['estarut'] ?? 1);
$mapLat = $routeData['lat_ini'] !== '' ? $routeData['lat_ini'] : 4.7110;
$mapLng = $routeData['lng_ini'] !== '' ? $routeData['lng_ini'] : -74.0721;
$idrutEdit = array_key_exists('idrut', $form) ? (int) $form['idrut'] : (int) $idrut;
$esEdicion = $idrutEdit > 0;
?>

<section class="container mb-5">
    <section style="padding: 3rem 0 2rem;">
        <div class="section-title">
            <i class="fa-solid fa-route fa-lg"></i><?= $esAdmin ? 'Rutas registradas' : 'Tus rutas' ?>
        </div>

        <?= servRenderFlash($flash); ?>
        <?php if ($errorRuta) { ?>
            <div class="alert alert-danger"><?= servH($errorRuta) ?></div>
        <?php } ?>
        <?php if ($errores) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errores as $error) { ?>
                        <li><?= servH($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    </section>

    <?php if (!$puedeVer) { ?>
        <div class="alert alert-warning">
            <i class="fa-solid fa-triangle-exclamation"></i>
            Para ver rutas necesitas el perfil <strong>Paseador</strong> o <strong>Admin</strong>.
        </div>
    <?php } else { ?>
        <?php if ($puedeGestionar) { ?>
        <section class="form-grid">
            <section>
                <span><?= $esEdicion ? 'Editar ruta' : 'Crear ruta' ?></span>
                <form class="card form-grid" id="formrutps" action="home.php?pg=12&amp;ope=save" method="POST">
                    <?= servCsrfField() ?>
                    <input type="hidden" name="idrut" value="<?= $idrutEdit ?>">
                    <input type="hidden" name="direccion_rut" value="<?= servH($routeData['direccion_rut']) ?>">
                    <input type="hidden" name="direccion_fin" value="<?= servH($routeData['direccion_fin']) ?>">
                    <input type="hidden" name="lat_ini" value="<?= servH($routeData['lat_ini']) ?>">
                    <input type="hidden" name="lng_ini" value="<?= servH($routeData['lng_ini']) ?>">
                    <input type="hidden" name="lat_fin" value="<?= servH($routeData['lat_fin']) ?>">
                    <input type="hidden" name="lng_fin" value="<?= servH($routeData['lng_fin']) ?>">
                    <input type="hidden" name="polylinerut" value="<?= servH($routeData['polylinerut']) ?>">

                    <div class="form-group col-md-11">
                        <label for="nomrut">Nombre de la ruta</label>
                        <input type="text" name="nomrut" id="nomrut" class="form-control" required maxlength="50"
                               value="<?= servH($nomrutVal) ?>">
                    </div>

                    <div class="form-group col-md-11">
                        <label>Puntos A y B</label>
                        <div class="route-points">
                            <div class="route-point is-active" data-route-point="A">
                                <div class="route-point-head">
                                    <span class="route-point-badge">A</span>
                                    <strong>Punto A</strong>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-route-mode="A" aria-pressed="true">Marcar A</button>
                                </div>
                                <div data-route-autocomplete="A"></div>
                                <p class="route-point-label" data-route-label="A"><?= servH($routeData['direccion_rut'] ?: 'Sin seleccionar') ?></p>
                            </div>
                            <div class="route-point" data-route-point="B">
                                <div class="route-point-head">
                                    <span class="route-point-badge">B</span>
                                    <strong>Punto B</strong>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-route-mode="B" aria-pressed="false">Marcar B</button>
                                </div>
                                <div data-route-autocomplete="B"></div>
                                <p class="route-point-label" data-route-label="B"><?= servH($routeData['direccion_fin'] ?: 'Sin seleccionar') ?></p>
                            </div>
                        </div>
                        <div class="route-editor-actions">
                            <button type="button" class="btn btn-primary" data-route-calculate>Enrutar</button>
                            <span class="route-editor-status" data-route-status>Busca A y B o haz clic en el mapa. Luego pulsa Enrutar.</span>
                        </div>
                    </div>

                    <div class="form-group col-md-5">
                        <label for="distrut">Distancia A→B→A (km)</label>
                        <input type="text" name="distrut" id="distrut" class="form-control" readonly
                               value="<?= servH($distrutVal) ?>">
                    </div>

                    <div class="form-group col-md-5">
                        <label for="duracion_min">Duración A→B→A (min)</label>
                        <input type="text" name="duracion_min" id="duracion_min" class="form-control" readonly
                               value="<?= servH($duracionVal) ?>">
                    </div>

                    <div class="form-group col-md-11">
                        <div class="route-editor-map"
                             data-serv-map
                             data-route-editor
                             data-map-id="DEMO_MAP_ID"
                             data-lat="<?= servH($mapLat) ?>"
                             data-lng="<?= servH($mapLng) ?>"
                             data-zoom="13"
                             data-route="<?= servH(json_encode($routeData, JSON_UNESCAPED_SLASHES)) ?>"></div>
                    </div>

                    <div class="form-group col-md-11">
                        <label for="referencia_rut">Referencia del punto A</label>
                        <input type="text" name="referencia_rut" id="referencia_rut" class="form-control" maxlength="255"
                               placeholder="Ej: Frente al parque"
                               value="<?= servH($referenciaVal) ?>">
                    </div>

                    <div class="form-group col-md-11">
                        <label for="referencia_fin">Referencia del punto B</label>
                        <input type="text" name="referencia_fin" id="referencia_fin" class="form-control" maxlength="255"
                               placeholder="Ej: Portería del conjunto"
                               value="<?= servH($referenciaFinVal) ?>">
                    </div>

                    <div class="form-group col-md-11">
                        <label for="idubi">Ubicación</label>
                        <select name="idubi" id="idubi" class="form-control form-select">
                            <option value="0" <?= (int) $idubiVal === 0 ? 'selected' : '' ?>>Sin zona específica</option>
                            <?php if (is_array($datUbi)) { foreach ($datUbi as $ubi) { ?>
                                <option value="<?= (int) $ubi['idubi'] ?>" <?= (int) $idubiVal === (int) $ubi['idubi'] ? 'selected' : '' ?>>
                                    <?= servH($ubi['nomubi']) ?> — <?= servH($ubi['depaubi']) ?>
                                </option>
                            <?php }} ?>
                        </select>
                    </div>

                    <div class="form-group col-md-11">
                        <label for="precioini">Precio base</label>
                        <input type="number" step="0.01" min="0" name="precioini" id="precioini" class="form-control" required
                               value="<?= servH($precioVal) ?>">
                    </div>

                    <div class="form-group col-md-5">
                        <label for="horaini">Hora inicio</label>
                        <input type="time" step="1800" name="horaini" id="horaini" class="form-control" required
                               value="<?= servH($horainiVal) ?>">
                    </div>

                    <div class="form-group col-md-5">
                        <label for="horafin">Hora fin</label>
                        <input type="time" step="1800" name="horafin" id="horafin" class="form-control" required
                               value="<?= servH($horafinVal) ?>">
                    </div>

                    <div class="form-group col-md-11">
                        <label for="estarut">Estado</label>
                        <select name="estarut" id="estarut" class="form-control form-select">
                            <option value="1" <?= (int) $estarutVal === 1 ? 'selected' : '' ?>>Activa</option>
                            <option value="2" <?= (int) $estarutVal === 2 ? 'selected' : '' ?>>Inactiva</option>
                        </select>
                    </div>

                    <div class="form-group col-md-11">
                        <button type="submit" class="btn btn-primary"><?= $esEdicion ? 'Actualizar ruta' : 'Crear ruta' ?></button>
                        <?php if ($esEdicion) { ?>
                            <a href="home.php?pg=12" class="btn btn-secondary">Cancelar edición</a>
                        <?php } ?>
                    </div>
                </form>
            </section>
        </section>
        <?php } else { ?>
            <div class="alert alert-info">
                <i class="fa-solid fa-eye"></i>
                Vista de solo lectura. Solo el perfil <strong>Paseador</strong> puede crear o modificar rutas.
            </div>
        <?php } ?>

        <section class="mt-4">
            <span>Rutas registradas</span>
            <div class="card p-3">
                <?php if (!empty($datAll)) { ?>
                <div class="table-responsive">
                    <table id="mitabla" class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Ruta</th>
                                <th>Recorrido</th>
                                <th>Ubicación</th>
                                <th>Horario</th>
                                <th>Precio</th>
                                <th>Distancia / duración</th>
                                <th>Estado</th>
                                <?php if ($puedeGestionar) { ?><th>Acciones</th><?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datAll as $dt) { ?>
                            <tr>
                                <td>
                                    <strong><?= servH($dt['nomrut']) ?></strong>
                                    <div class="small text-muted"><?= servH(trim(($dt['prinom'] ?? '') . ' ' . ($dt['priapel'] ?? ''))) ?></div>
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
                                <td><?= servH($dt['nomubi'] ?: 'Sin zona') ?></td>
                                <td><?= servH($dt['horaini_fmt']) ?> - <?= servH($dt['horafin_fmt']) ?></td>
                                <td><?= servPrice($dt['precioini']) ?></td>
                                <td>
                                    <?= $dt['distrut'] !== null ? servH(number_format((float) $dt['distrut'], 2, ',', '.')) . ' km' : '—' ?>
                                    <div class="small text-muted"><?= $dt['duracion_min'] !== null ? (int) $dt['duracion_min'] . ' min' : 'Sin duración' ?></div>
                                </td>
                                <td>
                                    <?php if ((int) $dt['estarut'] === 1) { ?>
                                        <span class="badge bg-success">Activa</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">Inactiva</span>
                                    <?php } ?>
                                </td>
                                <?php if ($puedeGestionar) { ?>
                                <td>
                                    <a href="home.php?pg=12&amp;ope=edi&amp;idrut=<?= (int) $dt['idrut'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="fa-solid fa-pencil" aria-hidden="true"></i>
                                    </a>
                                    <form action="home.php?pg=12&amp;ope=eli&amp;idrut=<?= (int) $dt['idrut'] ?>" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar la ruta?');">
                                        <?= servCsrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } else { ?>
                    <div class="alert alert-info mb-0">Todavía no hay rutas registradas.</div>
                <?php } ?>
            </div>
        </section>
    <?php } ?>
</section>
