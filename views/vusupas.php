<?php require_once("controllers/cusupas.php"); ?>

<section class="welcome-panel" aria-labelledby="walker-welcome">
    <div>
        <span class="eyebrow">Tu espacio de paseador</span>
        <h1 id="walker-welcome">Hola, <?= htmlspecialchars($pasNombre, ENT_QUOTES, 'UTF-8') ?>. Cada paseo empieza con un buen cuidado.</h1>
        <p>Consulta la operación de tus rutas, revisa las solicitudes pendientes y mantén tu información al día. <?= htmlspecialchars($pasRol, ENT_QUOTES, 'UTF-8') ?> · <?= date('d/m/Y') ?></p>
    </div>
    <div class="welcome-art" aria-hidden="true"><i class="fa-solid fa-person-walking"></i></div>
</section>

<?php if (!empty($errorPas)) { ?>
    <div class="alert alert-warning" role="alert"><?= htmlspecialchars($errorPas, ENT_QUOTES, 'UTF-8') ?></div>
<?php } ?>

<section class="mt-4" aria-labelledby="pas-accesos">
    <h5 class="section-title" id="pas-accesos">
        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
        Accesos rápidos
    </h5>
    <div class="dashboard-grid">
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