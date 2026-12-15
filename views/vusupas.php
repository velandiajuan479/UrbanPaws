<?php require_once("controllers/cusupas.php"); ?>

<section class="welcome-panel" aria-labelledby="walker-welcome">
    <div>
        <span class="eyebrow">Tu espacio de paseador</span>
        <h1 id="walker-welcome">Hola, <?= htmlspecialchars($pasNombre, ENT_QUOTES, 'UTF-8') ?>.</h1>
        <p>Revisa lo importante de tu día y gestiona tus paseos con claridad.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
            <span class="text-muted"><i class="fa-solid fa-user-shield me-2" aria-hidden="true" style="color:var(--brand-primary);"></i><?= htmlspecialchars($pasRol, ENT_QUOTES, 'UTF-8') ?></span>
            <span class="text-muted"><i class="fa-regular fa-calendar me-2" aria-hidden="true" style="color:var(--brand-primary);"></i><?= date('d/m/Y') ?></span>
        </div>
    </div>
    <div class="welcome-art" aria-hidden="true"><i class="fa-solid fa-person-walking"></i></div>
</section>

<?php if (!empty($errorPas)) { ?>
    <div class="alert alert-warning" role="alert"><?= htmlspecialchars($errorPas, ENT_QUOTES, 'UTF-8') ?></div>
<?php } ?>

<section class="mb-4" aria-labelledby="pas-notificaciones">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Panel</span>
            <h2 id="pas-notificaciones" class="mb-1" style="font-size:clamp(1.4rem,2.6vw,1.9rem);">Notificaciones</h2>
            <p>Lo más importante de tu operación, de un vistazo.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-form mb-0 h-100 p-3" style="<?= ((int) ($resumenPas['pendientes'] ?? 0) > 0) ? 'border-color:#efcfbf; box-shadow:0 14px 34px rgba(196,106,74,.10);' : '' ?>">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <span class="eyebrow">Solicitudes</span>
                        <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:2.2rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                            <?= (int) ($resumenPas['pendientes'] ?? 0) ?>
                        </div>
                        <p class="mb-0 mt-2">pendiente(s) por revisar</p>
                    </div>
                    <span class="tile-icon" style="display:grid;width:46px;height:46px;place-items:center;border-radius:14px;background:#f5e9df;color:var(--brand-accent);margin-bottom:0;flex:0 0 46px;">
                        <i class="fa-solid fa-bell" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-center gap-2 flex-wrap">
                    <?php if ((int) ($resumenPas['pendientes'] ?? 0) > 0) { ?>
                        <span class="badge bg-warning text-dark">Requiere atención</span>
                        <?php if (function_exists('up_puede_ver') && up_puede_ver(14)) { ?>
                            <a href="home.php?pg=14" class="btn btn-sm btn-primary">Revisar ahora</a>
                        <?php } ?>
                    <?php } else { ?>
                        <span class="badge bg-success">Todo al día</span>
                        <span class="text-muted small">Sin solicitudes pendientes</span>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-form mb-0 h-100 p-3">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <span class="eyebrow">Para hoy</span>
                        <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:2.2rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                            <?= (int) ($resumenPas['hoy'] ?? 0) ?>
                        </div>
                        <p class="mb-0 mt-2">paseo(s) programado(s) hoy</p>
                    </div>
                    <span class="tile-icon" style="display:grid;width:46px;height:46px;place-items:center;border-radius:14px;background:#e7eee4;color:var(--brand-primary);margin-bottom:0;flex:0 0 46px;">
                        <i class="fa-solid fa-calendar-day" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">
                        <i class="fa-solid fa-clock me-1" aria-hidden="true" style="color:var(--brand-accent);"></i>
                        <?= (int) ($resumenPas['proximos'] ?? 0) ?> próximo(s) en agenda
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-form mb-0 h-100 p-3">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <span class="eyebrow">Tu operación</span>
                        <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:2.2rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                            <?= (int) ($resumenPas['rutas_activas'] ?? 0) ?>
                        </div>
                        <p class="mb-0 mt-2">ruta(s) activa(s)</p>
                    </div>
                    <span class="tile-icon" style="display:grid;width:46px;height:46px;place-items:center;border-radius:14px;background:#e7eee4;color:var(--brand-primary);margin-bottom:0;flex:0 0 46px;">
                        <i class="fa-solid fa-route" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">
                        <i class="fa-solid fa-circle-check me-1" aria-hidden="true" style="color:var(--brand-primary);"></i>
                        <?= (int) ($resumenPas['aceptados'] ?? 0) ?> servicio(s) en curso
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-4" aria-labelledby="pas-accesos">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Acceso rápido</span>
            <h2 id="pas-accesos" class="mb-1" style="font-size:clamp(1.4rem,2.6vw,1.9rem);">Gestiona lo principal</h2>
            <p>Tu acción más importante, a un clic.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <?php if (function_exists('up_puede_ver') && up_puede_ver(14)) { ?>
            <a href="home.php?pg=14" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></span>
                <h2>Solicitudes</h2>
                <p>
                    <?php if ((int) ($resumenPas['pendientes'] ?? 0) > 0) { ?>
                        Tienes <strong><?= (int) ($resumenPas['pendientes'] ?? 0) ?></strong> solicitud(es) pendiente(s) por revisar.
                    <?php } else { ?>
                        Revisa y gestiona las solicitudes de paseo de tus rutas.
                    <?php } ?>
                </p>
                <span class="tile-action">Ver solicitudes <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
    </div>
</section>
