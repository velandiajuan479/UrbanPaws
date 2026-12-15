<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$cliId = (int) ($_SESSION['iduser'] ?? 0);
$cliNombre = trim((string) ($_SESSION['prinom'] ?? $_SESSION['nomusr'] ?? 'Cliente'));
$cliNombre = $cliNombre !== '' ? $cliNombre : 'Cliente';
$cliRol = trim((string) ($_SESSION['nomperf'] ?? ''));
if ($cliRol === '' && function_exists('up_permisos')) {
    $cliRol = up_permisos()->getNombreRol();
}
$cliRol = $cliRol !== '' ? $cliRol : 'Cliente UrbanPaws';

$totalMascotas = 0;
$paseosPendientes = 0;
$paseosProximos = 0;
$errorCli = null;

if ($cliId > 0) {
    try {
        require_once __DIR__ . '/../models/conexion.php';
        $conexion = (new Conexion())->get_conexion();

        try {
            $stmt = $conexion->prepare("SELECT COUNT(*) AS total FROM mascotas WHERE iduser = :iduser");
            $stmt->bindValue(':iduser', $cliId, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $totalMascotas = $row ? (int) ($row['total'] ?? 0) : 0;
        } catch (Exception $e) {
            error_log('UrbanPaws Cliente mascotas: ' . $e->getMessage());
        }

        try {
            $stmt = $conexion->prepare(
                "SELECT COUNT(*) AS total
                 FROM paseo
                 WHERE iduser = :iduser
                   AND UPPER(COALESCE(estapas, '')) IN ('SOLICITADO', 'PENDIENTE')"
            );
            $stmt->bindValue(':iduser', $cliId, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $paseosPendientes = $row ? (int) ($row['total'] ?? 0) : 0;
        } catch (Exception $e) {
            error_log('UrbanPaws Cliente paseos pendientes: ' . $e->getMessage());
        }

        try {
            $stmt = $conexion->prepare(
                "SELECT COUNT(*) AS total
                 FROM paseo
                 WHERE iduser = :iduser
                   AND inicio_programado IS NOT NULL
                   AND inicio_programado >= NOW()
                   AND UPPER(COALESCE(estapas, '')) IN ('SOLICITADO', 'PENDIENTE', 'ACEPTADO', 'APROBADO')"
            );
            $stmt->bindValue(':iduser', $cliId, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $paseosProximos = $row ? (int) ($row['total'] ?? 0) : 0;
        } catch (Exception $e) {
            error_log('UrbanPaws Cliente paseos próximos: ' . $e->getMessage());
        }
    } catch (Exception $e) {
        error_log('UrbanPaws Cliente dashboard: ' . $e->getMessage());
        $errorCli = 'No fue posible cargar el resumen de tu inicio.';
    }
}
?>

<section class="welcome-panel" aria-labelledby="client-welcome">
    <div>
        <span class="eyebrow">Tu espacio UrbanPaws</span>
        <h1 id="client-welcome">Hola, <?= htmlspecialchars($cliNombre, ENT_QUOTES, 'UTF-8') ?>.</h1>
        <p>Todo el cuidado de tu mascota, en un lugar claro y cercano.</p>
        <?php if (function_exists('up_puede_ver') && up_puede_ver(33)) { ?>
            <a class="btn btn-accent mt-3" href="home.php?pg=33">
                <i class="fa-solid fa-person-walking-arrow-right" aria-hidden="true"></i> Quiero ser paseador
            </a>
        <?php } ?>
        <div class="d-flex flex-wrap gap-3 mt-4">
            <span class="text-muted"><i class="fa-solid fa-user-shield me-2" aria-hidden="true" style="color:var(--brand-primary);"></i><?= htmlspecialchars($cliRol, ENT_QUOTES, 'UTF-8') ?></span>
            <span class="text-muted"><i class="fa-regular fa-calendar me-2" aria-hidden="true" style="color:var(--brand-primary);"></i><?= date('d/m/Y') ?></span>
        </div>
    </div>
    <div class="welcome-art" aria-hidden="true"><i class="fa-solid fa-paw"></i></div>
</section>

<?php if (!empty($errorCli)) { ?>
    <div class="alert alert-warning" role="alert"><?= htmlspecialchars($errorCli, ENT_QUOTES, 'UTF-8') ?></div>
<?php } ?>

<section class="mb-4" aria-labelledby="cli-notificaciones">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Panel</span>
            <h2 id="cli-notificaciones" class="mb-1" style="font-size:clamp(1.4rem,2.6vw,1.9rem);">Notificaciones</h2>
            <p>Lo más importante de tu cuenta, de un vistazo.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card card-form mb-0 h-100 p-3" style="<?= ($paseosPendientes > 0) ? 'border-color:#efcfbf; box-shadow:0 14px 34px rgba(196,106,74,.10);' : '' ?>">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <span class="eyebrow">Paseos</span>
                        <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:2.2rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                            <?= (int) $paseosPendientes ?>
                        </div>
                        <p class="mb-0 mt-2">solicitud(es) pendiente(s)</p>
                    </div>
                    <span class="tile-icon" style="display:grid;width:46px;height:46px;place-items:center;border-radius:14px;background:#f5e9df;color:var(--brand-accent);margin-bottom:0;flex:0 0 46px;">
                        <i class="fa-solid fa-bell" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3 d-flex align-items-center gap-2 flex-wrap">
                    <?php if ($paseosPendientes > 0) { ?>
                        <span class="badge bg-warning text-dark">En espera</span>
                        <?php if (function_exists('up_puede_ver') && (up_puede_ver(15) || up_puede_ver(14))) { ?>
                            <a href="home.php?pg=<?= up_puede_ver(15) ? 15 : 14 ?>" class="btn btn-sm btn-primary">Ver paseos</a>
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
                        <span class="eyebrow">Mis mascotas</span>
                        <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:2.2rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                            <?= (int) $totalMascotas ?>
                        </div>
                        <p class="mb-0 mt-2">mascota(s) registrada(s)</p>
                    </div>
                    <span class="tile-icon" style="display:grid;width:46px;height:46px;place-items:center;border-radius:14px;background:#e7eee4;color:var(--brand-primary);margin-bottom:0;flex:0 0 46px;">
                        <i class="fa-solid fa-paw" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">
                        <i class="fa-solid fa-heart me-1" aria-hidden="true" style="color:var(--brand-accent);"></i>
                        Su información y cuidado en un solo lugar
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-form mb-0 h-100 p-3">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div>
                        <span class="eyebrow">Próximos paseos</span>
                        <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:2.2rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                            <?= (int) $paseosProximos ?>
                        </div>
                        <p class="mb-0 mt-2">paseo(s) en agenda</p>
                    </div>
                    <span class="tile-icon" style="display:grid;width:46px;height:46px;place-items:center;border-radius:14px;background:#e7eee4;color:var(--brand-primary);margin-bottom:0;flex:0 0 46px;">
                        <i class="fa-solid fa-calendar-check" aria-hidden="true"></i>
                    </span>
                </div>
                <div class="mt-3">
                    <span class="text-muted small">
                        <i class="fa-solid fa-clock me-1" aria-hidden="true" style="color:var(--brand-primary);"></i>
                        Paseos programados o por confirmar
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mb-4" aria-labelledby="cli-accesos">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Acceso rápido</span>
            <h2 id="cli-accesos" class="mb-1" style="font-size:clamp(1.4rem,2.6vw,1.9rem);">Gestiona lo principal</h2>
            <p>Tu acción más importante, a un clic.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <?php if (function_exists('up_puede_ver') && up_puede_ver(15)) { ?>
            <a href="home.php?pg=15" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-person-walking" aria-hidden="true"></i></span>
                <h2>Mis paseos</h2>
                <p>
                    <?php if ($paseosPendientes > 0) { ?>
                        Tienes <strong><?= (int) $paseosPendientes ?></strong> solicitud(es) pendiente(s). Revisa el estado de tus paseos.
                    <?php } else { ?>
                        Revisa las solicitudes y el estado de los paseos agendados.
                    <?php } ?>
                </p>
                <span class="tile-action">Ver mis paseos <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } elseif (function_exists('up_puede_ver') && up_puede_ver(11)) { ?>
            <a href="home.php?pg=11" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-route" aria-hidden="true"></i></span>
                <h2>Rutas</h2>
                <p>Explora las rutas y horarios disponibles para compartir un paseo.</p>
                <span class="tile-action">Explorar rutas <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } elseif (function_exists('up_puede_ver') && up_puede_ver(9)) { ?>
            <a href="home.php?pg=9" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-paw" aria-hidden="true"></i></span>
                <h2>Mis mascotas</h2>
                <p>Consulta y actualiza la información y cuidado de tus mascotas.</p>
                <span class="tile-action">Ver mascotas <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
    </div>
</section>
