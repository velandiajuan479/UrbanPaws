<?php require_once __DIR__ . '/../../controllers/modcserv/cserrutps.php'; ?>

<?php
$idrutEdit = array_key_exists('idrut', $form) ? (int) $form['idrut'] : (int) $idrut;
$esEdicion = $idrutEdit > 0;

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
$duracionVal = array_key_exists('duracion_min', $form) ? $form['duracion_min'] : ($dtOn['duracion_min'] ?? '60');
$idubiVal = array_key_exists('idubi', $form) ? $form['idubi'] : ($dtOn['idubi'] ?? 0);
$precioVal = array_key_exists('precioini', $form) ? $form['precioini'] : ($dtOn['precioini'] ?? '');
$servtipoVal = array_key_exists('servtipo', $form) ? $form['servtipo'] : ($dtOn['servtipo'] ?? 'Individual');
$horainiVal = array_key_exists('horaini', $form) ? $form['horaini'] : ($dtOn['horaini_fmt'] ?? '');
$horafinVal = array_key_exists('horafin', $form) ? $form['horafin'] : ($dtOn['horafin_fmt'] ?? '');
$estarutVal = array_key_exists('estarut', $form) ? $form['estarut'] : ($dtOn['estarut'] ?? 1);

if (!$esEdicion && ($precioVal === '' || (float) $precioVal <= 0)) {
    $precioVal = '26000';
}

$puntoAVal = $routeData['direccion_rut'];
$puntoBVal = $routeData['direccion_fin'];
$mapLat = $routeData['lat_ini'] !== '' ? $routeData['lat_ini'] : 4.7110;
$mapLng = $routeData['lng_ini'] !== '' ? $routeData['lng_ini'] : -74.0721;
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
            <form class="card form-grid" id="formrutps"
                  action="home.php?pg=12&amp;ope=save" method="POST">
                <?= servCsrfField() ?>
                <input type="hidden" name="idrut" value="<?= $idrutEdit ?>">
                <input type="hidden" name="direccion_rut" value="<?= servH($routeData['direccion_rut']) ?>">
                <input type="hidden" name="direccion_fin" value="<?= servH($routeData['direccion_fin']) ?>">
                <input type="hidden" name="lat_ini" value="<?= servH($routeData['lat_ini']) ?>">
                <input type="hidden" name="lng_ini" value="<?= servH($routeData['lng_ini']) ?>">
                <input type="hidden" name="lat_fin" value="<?= servH($routeData['lat_fin']) ?>">
                <input type="hidden" name="lng_fin" value="<?= servH($routeData['lng_fin']) ?>">
                <input type="hidden" name="polylinerut" value="<?= servH($routeData['polylinerut']) ?>">
                <input type="hidden" name="referencia_rut" value="<?= servH($referenciaVal) ?>">
                <input type="hidden" name="referencia_fin" value="<?= servH($referenciaFinVal) ?>">

                <!-- COLUMNA IZQUIERDA: MAPA (6 columnas) -->
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <div class="route-editor-map"
                             data-serv-map
                             data-route-editor
                             data-map-id="DEMO_MAP_ID"
                             data-lat="<?= servH($mapLat) ?>"
                             data-lng="<?= servH($mapLng) ?>"
                             data-zoom="13"
                             data-route="<?= servH(json_encode($routeData, JSON_UNESCAPED_SLASHES)) ?>"></div>
                    </div>

                    <!-- COLUMNA DERECHA: FORMULARIO (6 columnas) -->
                    <div class="col-lg-6 col-md-6">
                        <!-- Fila 1: Nombre de la ruta y Tipo de servicio -->
                        <div class="row">
                            <div class="col-6">
                                <label for="nomrut">Nombre de la ruta</label>
                                <input type="text" name="nomrut" id="nomrut"
                                       class="form-control" required maxlength="50"
                                       value="<?= servH($nomrutVal) ?>">
                            </div>
                            <div class="col-6">
                                <label for="servtipo">Tipo de servicio</label>
                                <select name="servtipo" id="servtipo"
                                        class="form-control form-select" required>
                                    <option value="Individual"
                                            <?= (($servtipoVal??'')==='Individual')?'selected':''?>>Individual</option>
                                    <option value="Grupal"
                                            <?= (($servtipoVal??'')==='Grupal')?'selected':''?>>Grupal</option>
                                </select>
                            </div>
                        </div>

                        <!-- Fila 2: Ubicación y Precio base -->
                        <div class="row">
                            <div class="col-7">
                                <label for="idubi">Ubicación</label>
                                <select name="idubi" id="idubi"
                                        class="form-control form-select">
                                    <option value="0" <?= (int)(($idubiVal??0)===0)?'selected':''?>
                                      >Sin zona específica</option>
                                    <?php if (is_array($datUbi)) { foreach ($datUbi as $ubi) { ?>
                                        <option value="<?= (int)$ubi['idubi'] ?>"
                                                <?= (int)(($idubiVal??0)===(int)$ubi['idubi'])?'selected':'' ?>>
                                            <?= servH($ubi['nomubi']) ?> — <?= servH($ubi['depaubi']) ?>
                                        </option>
                                    <?php }} ?>
                                </select>
                            </div>
                            <div class="col-5">
                                <label for="precioini">Precio base</label>
                                <input type="number" step="0.01" min="0" name="precioini"
                                       id="precioini" class="form-control" required
                                       value="<?= servH($precioVal) ?>">
                            </div>
                        </div>

                        <!-- Fila 3: Distancia y Duración (60 min fijo) -->
                        <div class="row">
                            <div class="col-6">
                                <label for="distrut">Distancia A → B → A (km)</label>
                                <input type="text" name="distrut" id="distrut"
                                       class="form-control" readonly
                               value="<?= servH($distrutVal) ?>">
                            </div>
                            <div class="col-6">
                                <label for="duracion_min">Duración A → B → A (min)</label>
                                <input type="text" name="duracion_min" id="duracion_min"
                                       class="form-control" readonly value="<?= servH($duracionVal) ?>">
                            </div>
                        </div>

                        <!-- Punto A y B (input manual, click en mapa para fijar) -->
                        <div class="row">
                            <div class="col-6">
                                <label for="punto_a">Punto A</label>
                                <input type="text" name="punto_a" id="punto_a"
                                       class="form-control" data-route-input="A" readonly
                                       placeholder="Haz clic en el mapa"
                                       value="<?= servH($puntoAVal) ?>">
                            </div>
                            <div class="col-6">
                                <label for="punto_b">Punto B</label>
                                <input type="text" name="punto_b" id="punto_b"
                                       class="form-control" data-route-input="B" readonly
                                       placeholder="Haz clic en el mapa"
                                       value="<?= servH($puntoBVal) ?>">
                            </div>
                        </div>
                        <div class="small text-muted mt-2" data-route-status></div>

                        <!-- Fila 4: Hora inicio, Hora fin y Estado -->
                        <div class="row">
                            <div class="col-4">
                                <label for="horaini">Hora inicio</label>
                                <input type="time" step="1800" name="horaini"
                                       id="horaini" class="form-control" required
                                       value="<?= servH($horainiVal) ?>">
                            </div>
                            <div class="col-4">
                                <label for="horafin">Hora fin</label>
                                <input type="time" step="1800" name="horafin"
                                       id="horafin" class="form-control" required
                                       value="<?= servH($horafinVal) ?>">
                            </div>
                            <div class="col-4">
                                <label for="estarut">Estado</label>
                                <select name="estarut" id="estarut"
                                        class="form-control form-select">
                                    <option value="1"
                                            <?= (int)$estarutVal===1?'selected':''?>>Activa</option>
                                    <option value="2"
                                            <?= (int)$estarutVal===2?'selected':''?>>Inactiva</option>
                                </select>
                            </div>
                        </div>

                        <!-- Botón “Crear ruta” alineado a la DERECHA -->
                        <div class="text-end mt-3">
                            <button type="submit"
                                    class="btn btn-primary">
                                <?= $esEdicion ? 'Actualizar ruta' : 'Crear ruta' ?>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
        <?php } else { ?>
            <div class="alert alert-info">
                <i class="fa-solid fa-eye"></i>
                Vista de solo lectura. Solo el perfil <strong>Paseador</strong>
                puede crear o modificar rutas.
            </div>
        <?php } ?>

        <!-- Tabla de rutas registradas (sin cambios) -->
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
                                    <a href="home.php?pg=12&ope=edi&idrut=<?= (int) $dt['idrut'] ?>" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="fa-solid fa-pencil" aria-hidden="true"></i>
                                    </a>
                                    <form action="home.php?pg=12&ope=eli&idrut=<?= (int) $dt['idrut'] ?>" method="POST" class="d-inline"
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
    </section>
</section>

<?php } ?>