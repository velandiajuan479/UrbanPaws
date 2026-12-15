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
        <div class="d-flex flex-wrap gap-3 mt-4">
            <span class="text-muted"><i class="fa-solid fa-user-shield me-2" aria-hidden="true" style="color:var(--brand-primary);"></i><?= htmlspecialchars($cliRol, ENT_QUOTES, 'UTF-8') ?></span>
            <span class="text-muted"><i class="fa-regular fa-calendar me-2" aria-hidden="true" style="color:var(--brand-primary);"></i><?= date('d/m/Y') ?></span>
        </div>
    </div>
    <div class="welcome-art" aria-hidden="true"><i class="fa-solid fa-paw"></i></div>
</section>

<section class="dashboard-grid" aria-label="Accesos principales">
    <?php if (up_puede_ver(9)) { ?>
    <a href="home.php?pg=9&amp;iduser=<?= (int) ($_SESSION['iduser'] ?? 0) ?>" class="card dashboard-card">
        <span class="tile-icon"><i class="fa-solid fa-paw" aria-hidden="true"></i></span>
        <h2>Mis mascotas</h2>
        <p>Consulta y actualiza sus datos, notas y documentos de cuidado.</p>
        <span class="tile-action">Ver mascotas <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>
    <?php } ?>
    <?php if (up_puede_ver(11)) { ?>
    <a href="home.php?pg=11" class="card dashboard-card">
        <span class="tile-icon"><i class="fa-solid fa-route" aria-hidden="true"></i></span>
        <h2>Rutas</h2>
        <p>Explora las rutas y horarios disponibles para compartir un paseo.</p>
        <span class="tile-action">Explorar rutas <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>
    <?php } ?>
    <?php if (up_puede_ver(14)) { ?>
    <a href="home.php?pg=14" class="card dashboard-card">
        <span class="tile-icon"><i class="fa-solid fa-person-walking" aria-hidden="true"></i></span>
        <h2>Mis paseos</h2>
        <p>Revisa las solicitudes y el estado de los paseos agendados.</p>
        <span class="tile-action">Ver paseos <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>
    <?php } ?>
    <?php if (up_puede_ver(21)) { ?>
    <a href="home.php?pg=21" class="card dashboard-card">
        <span class="tile-icon"><i class="fa-solid fa-message" aria-hidden="true"></i></span>
        <h2>PQRSF</h2>
        <p>Envía una petición, queja, reclamo, sugerencia o felicitación.</p>
        <span class="tile-action">Radicar PQRSF <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>
    <?php } ?>
    <?php if (up_puede_ver(19)) { ?>
    <a href="home.php?pg=19" class="card dashboard-card">
        <span class="tile-icon"><i class="fa-solid fa-file-invoice" aria-hidden="true"></i></span>
        <h2>Facturación</h2>
        <p>Encuentra el historial de facturas relacionadas con tus servicios.</p>
        <span class="tile-action">Consultar facturas <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>
    <?php } ?>
    <?php if (up_puede_ver(7)) { ?>
    <a href="home.php?pg=7&amp;iduser=<?= (int) ($_SESSION['iduser'] ?? 0) ?>" class="card dashboard-card">
        <span class="tile-icon"><i class="fa-solid fa-id-card" aria-hidden="true"></i></span>
        <h2>Mis datos</h2>
        <p>Mantén tus datos de contacto y ubicación al día.</p>
        <span class="tile-action">Editar información <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>
    <?php } ?>
    <?php if (up_puede_ver(4)) { ?>
    <a href="home.php?pg=4" class="card dashboard-card">
        <span class="tile-icon"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
        <h2>Mi perfil</h2>
        <p>Consulta la información básica de tu cuenta UrbanPaws.</p>
        <span class="tile-action">Abrir perfil <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
    </a>
    <?php } ?>
</section>
