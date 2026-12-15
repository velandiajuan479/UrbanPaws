<?php require_once("controllers/cusupas.php"); ?>

<section class="welcome-panel pas-hero" aria-labelledby="walker-welcome">
    <div class="pas-hero-copy">
        <span class="eyebrow">Tu espacio de paseador</span>
        <h1 id="walker-welcome">Hola, <?= htmlspecialchars($pasNombre, ENT_QUOTES, 'UTF-8') ?>. Tu operación, clara y en un solo lugar.</h1>
        <p>Revisa tus servicios, responde solicitudes y mantén el control de tus rutas sin perder de vista lo importante.</p>
        <div class="pas-hero-meta">
            <span class="pas-pill"><i class="fa-solid fa-user-shield" aria-hidden="true"></i><?= htmlspecialchars($pasRol, ENT_QUOTES, 'UTF-8') ?></span>
            <span class="pas-pill"><i class="fa-regular fa-calendar" aria-hidden="true"></i><?= date('d/m/Y') ?></span>
            <span class="pas-pill"><i class="fa-solid fa-clock" aria-hidden="true"></i><?= (int) ($resumenPas['hoy'] ?? 0) ?> para hoy</span>
        </div>
    </div>
    <div class="pas-hero-side">
        <div class="pas-hero-kpi">
            <span class="pas-hero-kpi-label">Pendientes por revisar</span>
            <strong><?= (int) ($resumenPas['pendientes'] ?? 0) ?></strong>
            <span class="pas-hero-kpi-note">solicitudes esperando respuesta</span>
        </div>
        <div class="welcome-art" aria-hidden="true"><i class="fa-solid fa-person-walking"></i></div>
    </div>
</section>

<?php if (!empty($errorPas)) { ?>
    <div class="alert alert-warning" role="alert"><?= htmlspecialchars($errorPas, ENT_QUOTES, 'UTF-8') ?></div>
<?php } ?>

<section class="pas-resumen" aria-label="Resumen de tu operación">
    <article class="card pas-stat">
        <span class="tile-icon"><i class="fa-solid fa-route" aria-hidden="true"></i></span>
        <span class="eyebrow">Rutas</span>
        <strong class="pas-stat-val"><?= (int) ($resumenPas['rutas'] ?? 0) ?></strong>
        <span class="pas-stat-nota"><?= (int) ($resumenPas['rutas_activas'] ?? 0) ?> activas</span>
    </article>
    <article class="card pas-stat">
        <span class="tile-icon"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
        <span class="eyebrow">Por revisar</span>
        <strong class="pas-stat-val"><?= (int) ($resumenPas['pendientes'] ?? 0) ?></strong>
        <span class="pas-stat-nota">Solicitudes pendientes</span>
    </article>
    <article class="card pas-stat">
        <span class="tile-icon"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span>
        <span class="eyebrow">Agenda</span>
        <strong class="pas-stat-val"><?= (int) ($resumenPas['proximos'] ?? 0) ?></strong>
        <span class="pas-stat-nota">Próximos paseos programados</span>
    </article>
    <article class="card pas-stat">
        <span class="tile-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
        <span class="eyebrow">Realizados</span>
        <strong class="pas-stat-val"><?= (int) ($resumenPas['terminados'] ?? 0) ?></strong>
        <span class="pas-stat-nota"><?= (int) ($resumenPas['aceptados'] ?? 0) ?> aceptados en curso</span>
    </article>
    <article class="card pas-stat">
        <span class="tile-icon"><i class="fa-solid fa-star" aria-hidden="true"></i></span>
        <span class="eyebrow">Calificación</span>
        <strong class="pas-stat-val"><?= $resumenPas['promedio'] !== NULL ? htmlspecialchars((string) $resumenPas['promedio'], ENT_QUOTES, 'UTF-8') : '—' ?></strong>
        <span class="pas-stat-nota"><?= (int) ($resumenPas['calificaciones'] ?? 0) ?> evaluaciones</span>
    </article>
</section>

<div class="pas-layout">
    <div class="pas-main">
        <section class="card card-form pas-panel" aria-labelledby="pas-agenda">
            <div class="pas-panel-head">
                <div>
                    <span class="eyebrow">Agenda</span>
                    <h5 class="section-title mb-0" id="pas-agenda"><i class="fa-solid fa-calendar-day" aria-hidden="true"></i>Próximos paseos</h5>
                </div>
                <span class="pas-count"><?= count($proximosPas) ?> próximos</span>
            </div>
            <?php if (!empty($proximosPas)) { ?>
                <div class="pas-agenda">
                    <?php foreach ($proximosPas as $item) {
                        $cliente = trim((string) ($item['prinom'] ?? '') . ' ' . (string) ($item['priapel'] ?? ''));
                        $cliente = $cliente !== '' ? $cliente : 'Cliente';
                    ?>
                        <article class="pas-agenda-item">
                            <div class="pas-agenda-time">
                                <span class="pas-agenda-date"><i class="fa-regular fa-clock" aria-hidden="true"></i><?= htmlspecialchars(pas_fecha($item['inicio_programado'] ?? NULL), ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="badge <?= pas_clase_estado($item['estapas'] ?? '') ?>"><?= htmlspecialchars(pas_texto_estado($item['estapas'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <div class="pas-agenda-body">
                                <strong><?= htmlspecialchars((string) ($item['nomrut'] ?? 'Ruta sin nombre'), ENT_QUOTES, 'UTF-8') ?></strong>
                                <p class="pas-agenda-meta">
                                    <span><i class="fa-solid fa-user" aria-hidden="true"></i><?= htmlspecialchars($cliente, ENT_QUOTES, 'UTF-8') ?></span>
                                    <span><i class="fa-solid fa-paw" aria-hidden="true"></i><?= htmlspecialchars((string) ($item['nommasc'] ?? 'Sin mascota'), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php if (!empty($item['servtipo'])) { ?>
                                        <span><i class="fa-solid fa-tag" aria-hidden="true"></i><?= htmlspecialchars((string) $item['servtipo'], ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php } ?>
                                </p>
                            </div>
                            <div class="pas-agenda-aside">
                                <span class="pas-price"><?= htmlspecialchars(pas_precio($item['precioini'] ?? NULL), ENT_QUOTES, 'UTF-8') ?></span>
                                <small><?= $item['distrut'] !== NULL ? htmlspecialchars(number_format((float) $item['distrut'], 1) . ' km', ENT_QUOTES, 'UTF-8') : 'Distancia n/d' ?></small>
                            </div>
                        </article>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p class="pas-empty"><i class="fa-regular fa-calendar-xmark" aria-hidden="true"></i>No tienes paseos próximos programados. Cuando haya agenda, la verás aquí.</p>
            <?php } ?>
        </section>

        <section class="card card-form pas-panel" aria-labelledby="pas-solicitudes">
            <div class="pas-panel-head">
                <div>
                    <span class="eyebrow">Servicios</span>
                    <h5 class="section-title mb-0" id="pas-solicitudes"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i>Solicitudes y servicios recientes</h5>
                </div>
                <span class="pas-count"><?= count($solicitudesPas) ?> registros</span>
            </div>
            <?php if (!empty($solicitudesPas)) { ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle pas-table">
                        <thead>
                            <tr>
                                <th>Servicio / ruta</th>
                                <th>Cliente</th>
                                <th>Mascota</th>
                                <th>Programado</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($solicitudesPas as $solicitud) {
                                $cliente = trim((string) ($solicitud['prinom'] ?? '') . ' ' . (string) ($solicitud['priapel'] ?? ''));
                                $cliente = $cliente !== '' ? $cliente : 'Cliente';
                            ?>
                                <tr>
                                    <td>
                                        <div class="pas-service-cell">
                                            <strong><?= htmlspecialchars((string) ($solicitud['nomrut'] ?? 'Ruta sin nombre'), ENT_QUOTES, 'UTF-8') ?></strong>
                                            <small><?= htmlspecialchars((string) ($solicitud['servtipo'] ?: 'Servicio de paseo'), ENT_QUOTES, 'UTF-8') ?><?= $solicitud['precioini'] !== NULL ? ' · ' . htmlspecialchars(pas_precio($solicitud['precioini']), ENT_QUOTES, 'UTF-8') : '' ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="pas-client">
                                            <span class="pas-avatar" aria-hidden="true"><?= htmlspecialchars(pas_inicial($cliente), ENT_QUOTES, 'UTF-8') ?></span>
                                            <span class="pas-client-text">
                                                <strong><?= htmlspecialchars($cliente, ENT_QUOTES, 'UTF-8') ?></strong>
                                                <small><?= !empty($solicitud['teleu']) ? htmlspecialchars((string) $solicitud['teleu'], ENT_QUOTES, 'UTF-8') : 'Sin teléfono' ?></small>
                                            </span>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars((string) ($solicitud['nommasc'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars(pas_fecha($solicitud['inicio_programado'] ?? NULL), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge <?= pas_clase_estado($solicitud['estapas'] ?? '') ?>"><?= htmlspecialchars(pas_texto_estado($solicitud['estapas'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } else { ?>
                <p class="pas-empty"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>Todavía no hay solicitudes en tus rutas. Cuando un cliente agende un paseo, aparecerá aquí.</p>
            <?php } ?>
        </section>
    </div>

    <div class="pas-side">
        <section class="card card-form pas-panel" aria-labelledby="pas-servicios">
            <div class="pas-panel-head">
                <div>
                    <span class="eyebrow">Panorama</span>
                    <h5 class="section-title mb-0" id="pas-servicios"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i>Estado de servicios</h5>
                </div>
            </div>
            <?php if (!empty($serviciosEstado)) { ?>
                <ul class="pas-breakdown">
                    <?php foreach ($serviciosEstado as $fila) {
                        $estado = (string) ($fila['estado'] ?? 'SIN ESTADO');
                        $total = (int) ($fila['total'] ?? 0);
                        $base = max(1, (int) ($resumenPas['total'] ?? 0));
                        $pct = (int) round(($total / $base) * 100);
                    ?>
                        <li class="pas-breakdown-item">
                            <div class="pas-breakdown-row">
                                <span class="badge <?= pas_clase_estado($estado) ?>"><?= htmlspecialchars(pas_texto_estado($estado), ENT_QUOTES, 'UTF-8') ?></span>
                                <strong><?= $total ?></strong>
                            </div>
                            <div class="pas-progress" aria-hidden="true"><span style="width: <?= $pct ?>%"></span></div>
                        </li>
                    <?php } ?>
                </ul>   
            <?php } else { ?>
                <p class="pas-empty"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i>Aún no hay datos de servicios para mostrar.</p>
            <?php } ?>

            <?php if (!empty($serviciosTipo)) { ?>
                <div class="pas-subsection">
                    <h6 class="pas-subtitle"><i class="fa-solid fa-tags" aria-hidden="true"></i>Tipos de servicio</h6>
                    <ul class="pas-type-list">
                        <?php foreach ($serviciosTipo as $tipo) { ?>
                            <li class="pas-type-item">
                                <span><?= htmlspecialchars((string) ($tipo['tipo'] ?? 'Sin tipo'), ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="pas-type-count"><?= (int) ($tipo['total'] ?? 0) ?></span>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>
        </section>

        <section class="card card-form pas-panel" aria-labelledby="pas-rutas">
            <div class="pas-panel-head">
                <div>
                    <span class="eyebrow">Oferta</span>
                    <h5 class="section-title mb-0" id="pas-rutas"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>Mis rutas</h5>
                </div>
                <span class="pas-count"><?= count($rutasPas) ?></span>
            </div>
            <?php if (!empty($rutasPas)) { ?>
                <ul class="pas-lista">
                    <?php foreach ($rutasPas as $ruta) { ?>
                        <li class="pas-lista-item">
                            <span class="pas-lista-icono"><i class="fa-solid fa-route" aria-hidden="true"></i></span>
                            <div class="pas-lista-texto">
                                <div class="pas-ruta-top">
                                    <strong><?= htmlspecialchars((string) ($ruta['nomrut'] ?? 'Ruta sin nombre'), ENT_QUOTES, 'UTF-8') ?></strong>
                                    <?php if ((int) ($ruta['estarut'] ?? 0) === 1) { ?>
                                        <span class="badge bg-success">Activa</span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary">Inactiva</span>
                                    <?php } ?>
                                </div>
                                <small>
                                    <?= !empty($ruta['nomubi']) ? htmlspecialchars((string) $ruta['nomubi'], ENT_QUOTES, 'UTF-8') . ' · ' : '' ?>
                                    <?= $ruta['distrut'] !== NULL ? htmlspecialchars(number_format((float) $ruta['distrut'], 1) . ' km', ENT_QUOTES, 'UTF-8') : 'Distancia n/d' ?>
                                    · <?= htmlspecialchars(pas_hora($ruta['horaini'] ?? NULL), ENT_QUOTES, 'UTF-8') ?>-<?= htmlspecialchars(pas_hora($ruta['horafin'] ?? NULL), ENT_QUOTES, 'UTF-8') ?>
                                </small>
                                <small>
                                    <?= htmlspecialchars(pas_precio($ruta['precioini'] ?? NULL), ENT_QUOTES, 'UTF-8') ?>
                                    · <?= (int) ($ruta['total_paseos'] ?? 0) ?> paseos
                                    <?php if ((int) ($ruta['pendientes'] ?? 0) > 0) { ?>
                                        · <span class="text-warning"><?= (int) $ruta['pendientes'] ?> pendientes</span>
                                    <?php } ?>
                                </small>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            <?php } else { ?>
                <p class="pas-empty"><i class="fa-solid fa-map-location-dot" aria-hidden="true"></i>Aún no tienes rutas registradas a tu nombre.</p>
            <?php } ?>
        </section>
    </div>
</div>

<section class="mt-4" aria-labelledby="pas-accesos">
    <div class="pas-panel-head mb-3">
        <div>
            <span class="eyebrow">Atajos</span>
            <h5 class="section-title mb-0" id="pas-accesos"><i class="fa-solid fa-bolt" aria-hidden="true"></i>Accesos rápidos</h5>
        </div>
    </div>
    <div class="dashboard-grid pas-quick-grid">
        <?php if (function_exists('up_puede_ver') && up_puede_ver(4)) { ?>
            <a href="home.php?pg=4" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-id-card" aria-hidden="true"></i></span>
                <h2>Mi perfil</h2>
                <p>Consulta la información básica de tu cuenta UrbanPaws.</p>
                <span class="tile-action">Abrir perfil <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
        <?php if (function_exists('up_puede_ver') && up_puede_ver(7)) { ?>
            <a href="home.php?pg=7&amp;iduser=<?= $pasId ?>" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-address-card" aria-hidden="true"></i></span>
                <h2>Mis datos</h2>
                <p>Actualiza tu información de contacto y mantén tus datos al día.</p>
                <span class="tile-action">Editar información <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
        <?php if (function_exists('up_puede_ver') && up_puede_ver(14)) { ?>
            <a href="home.php?pg=14" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></span>
                <h2>Solicitudes</h2>
                <p>Revisa y gestiona las solicitudes de paseo de tus rutas.</p>
                <span class="tile-action">Ver solicitudes <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
        <?php if (function_exists('up_puede_ver') && up_puede_ver(19)) { ?>
            <a href="home.php?pg=19" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                <h2>Facturación</h2>
                <p>Consulta los documentos registrados en el sistema.</p>
                <span class="tile-action">Ver facturación <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
    </div>
</section>
