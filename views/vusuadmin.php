<?php
require_once("controllers/cusuadmin.php");

// pg=1 (inicio del admin) muestra accesos rápidos.
// pg=2 muestra la administración completa (formulario, listado y permisos).
$pgActual = isset($pg) ? (int) $pg : (isset($_GET['pg']) ? (int) $_GET['pg'] : 2);
$mostrarHub = ($pgActual === 1);
?>

<div class="admin-panel">
    <style>
        .admin-panel .admin-quick { margin-bottom: .5rem; }
        .admin-panel .admin-quick-grid {
            display: grid;
            grid-template-columns: repeat(12, minmax(0, 1fr));
            gap: 1rem;
        }
        .admin-panel .admin-quick-card {
            grid-column: span 3;
            min-height: 160px;
            padding: 1.15rem 1.2rem;
        }
        .admin-panel .admin-quick-card .tile-icon {
            width: 42px;
            height: 42px;
            margin-bottom: .9rem;
            font-size: 1rem;
        }
        .admin-panel .admin-quick-card h2 { font-size: 1.05rem; margin-bottom: .35rem; }
        .admin-panel .admin-quick-card p { font-size: .78rem; margin-bottom: .9rem; max-width: none; }
        .admin-panel .admin-section { margin-bottom: 1.5rem; }
        .admin-panel .admin-section-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }
        .admin-panel .admin-section-head .section-title { margin-bottom: .2rem; }
        .admin-panel .admin-section-head p {
            margin: 0;
            color: var(--text-muted);
            font-size: .86rem;
            max-width: 72ch;
        }
        .admin-panel .admin-anchor { scroll-margin-top: 90px; }
        @media (max-width: 1199.98px) {
            .admin-panel .admin-quick-card { grid-column: span 4; }
        }
        @media (max-width: 767.98px) {
            .admin-panel .admin-quick-card { grid-column: span 6; min-height: 140px; }
        }
        @media (max-width: 575.98px) {
            .admin-panel .admin-quick-card { grid-column: span 12; min-height: 0; }
            .admin-panel .admin-section-head { flex-direction: column; }
        }
    </style>

    <section class="welcome-panel" aria-labelledby="admin-welcome">
        <div>
            <span class="eyebrow">Administración UrbanPaws</span>
            <h1 id="admin-welcome">Una vista clara para cuidar cada detalle.</h1>
            <p><?= $mostrarHub
                ? 'Accede rápido a la gestión de usuarios, permisos y configuración del sistema desde este panel.'
                : 'Crea y edita usuarios, asigna roles y define qué páginas trabaja cada perfil.' ?></p>
        </div>
        <div class="welcome-art" aria-hidden="true"><i class="fa-solid fa-leaf"></i></div>
    </section>

    <?php if (!empty($msgOk)) { ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($msgOk, ENT_QUOTES, 'UTF-8') ?></div>
    <?php } ?>
    <?php if (!empty($msgErr)) { ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($msgErr, ENT_QUOTES, 'UTF-8') ?></div>
    <?php } ?>

    <?php if ($mostrarHub) { ?>
        <?php
        $pendientesPaseadores = 0;
        $totalUsuarios = is_array($datAll ?? null) ? count($datAll) : 0;
        $totalPerfiles = is_array($datPerf ?? null) ? count($datPerf) : 0;
        $totalPaginas = is_array($datPag ?? null) ? count($datPag) : 0;
        if (is_array($datAll ?? null)) {
            foreach ($datAll as $u) {
                $rolesU = strtolower((string) ($u['nomperf'] ?? ''));
                if ((int) ($u['estusr'] ?? -1) === 0 && strpos($rolesU, 'paseador') !== false) {
                    $pendientesPaseadores++;
                }
            }
        }
        ?>

        <section class="admin-section" aria-labelledby="admin-notif-title">
            <div class="admin-section-head">
                <div>
                    <h2 class="section-title" id="admin-notif-title">
                        <i class="fa-solid fa-bell"></i>
                        Notificaciones
                    </h2>
                    <p>Un resumen rápido de lo que requiere tu atención.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card card-form mb-0 h-100 p-3">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <span class="eyebrow">Paseadores</span>
                                <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:1.9rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                                    <?= (int) $pendientesPaseadores ?>
                                </div>
                                <p class="mb-0 mt-2">pendiente(s) por validar</p>
                            </div>
                            <span class="tile-icon" style="display:grid;width:42px;height:42px;place-items:center;border-radius:13px;background:#f5e9df;color:var(--brand-accent);margin-bottom:0;flex:0 0 42px;">
                                <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div class="mt-3">
                            <?php if ($pendientesPaseadores > 0) { ?>
                                <span class="badge bg-warning text-dark">Requiere atención</span>
                                <a href="home.php?pg=6" class="btn btn-sm btn-outline ms-2">Revisar</a>
                            <?php } else { ?>
                                <span class="badge bg-success">Sin pendientes</span>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-form mb-0 h-100 p-3">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <span class="eyebrow">Usuarios</span>
                                <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:1.9rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                                    <?= (int) $totalUsuarios ?>
                                </div>
                                <p class="mb-0 mt-2">usuario(s) registrados</p>
                            </div>
                            <span class="tile-icon" style="display:grid;width:42px;height:42px;place-items:center;border-radius:13px;background:#e7eee4;color:var(--brand-primary);margin-bottom:0;flex:0 0 42px;">
                                <i class="fa-solid fa-users" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div class="mt-3">
                            <span class="text-muted small">Cuentas en el sistema</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-form mb-0 h-100 p-3">
                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <span class="eyebrow">Configuración</span>
                                <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:1.9rem;line-height:1;color:var(--brand-dark);font-weight:800;">
                                    <?= (int) $totalPerfiles ?> <small class="text-muted" style="font-size:.9rem;font-weight:700;">perfiles</small>
                                </div>
                                <p class="mb-0 mt-2"><?= (int) $totalPaginas ?> página(s) disponibles</p>
                            </div>
                            <span class="tile-icon" style="display:grid;width:42px;height:42px;place-items:center;border-radius:13px;background:#e7eee4;color:var(--brand-primary);margin-bottom:0;flex:0 0 42px;">
                                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                            </span>
                        </div>
                        <div class="mt-3">
                            <span class="text-muted small">Perfiles y permisos del sistema</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="admin-quick admin-section" aria-labelledby="admin-quick-title">
            <div class="admin-section-head">
                <div>
                    <h2 class="section-title" id="admin-quick-title">
                        <i class="fa-solid fa-bolt"></i>
                        Accesos rápidos
                    </h2>
                    <p>Las gestiones más frecuentes. Los demás servicios están disponibles en el menú superior.</p>
                </div>
            </div>

            <div class="admin-quick-grid" aria-label="Accesos rápidos de administración">
                <a href="home.php?pg=6" class="card dashboard-card admin-quick-card">
                    <span class="tile-icon"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span>
                    <h2>Validar paseadores</h2>
                    <p>Revisa solicitudes pendientes.</p>
                    <span class="tile-action">Abrir <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <a href="home.php?pg=2#admin-usuarios" class="card dashboard-card admin-quick-card">
                    <span class="tile-icon"><i class="fa-solid fa-users-gear" aria-hidden="true"></i></span>
                    <h2>Administrar usuarios</h2>
                    <p>Crear, editar, listar y gestionar cuentas.</p>
                    <span class="tile-action">Abrir <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <a href="home.php?pg=2#admin-permisos" class="card dashboard-card admin-quick-card">
                    <span class="tile-icon"><i class="fa-solid fa-table-cells" aria-hidden="true"></i></span>
                    <h2>Permisos por perfil</h2>
                    <p>Define qué páginas ve cada rol.</p>
                    <span class="tile-action">Abrir <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
                <a href="home.php?pg=8" class="card dashboard-card admin-quick-card">
                    <span class="tile-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
                    <h2>Ubicaciones</h2>
                    <p>Gestiona zonas y ubicaciones.</p>
                    <span class="tile-action">Abrir <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </a>
            </div>
        </section>

    <?php } else { ?>
<section class="mt-4" aria-labelledby="admin-accesos">
    <h5 class="section-title" id="admin-accesos">
        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
        Accesos rápidos
    </h5>
    <div class="dashboard-grid">
        <?php if (up_puede_ver(7)) { ?>
            <a href="home.php?pg=7&amp;iduser=<?= (int) ($_SESSION['iduser'] ?? 0) ?>" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-address-card" aria-hidden="true"></i></span>
                <h2>Mis datos</h2>
                <p>Actualiza tu información de contacto y mantén tus datos al día.</p>
                <span class="tile-action">Editar información <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
        <?php if (up_puede_ver(2)) { ?>
            <a href="home.php?pg=2" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
                <h2>Mi perfil</h2>
                <p>Consulta y edita los datos de tu perfil de administrador.</p>
                <span class="tile-action">Abrir perfil <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
        <?php if (up_puede_ver(23)) { ?>
            <a href="home.php?pg=23" class="card dashboard-card">
                <span class="tile-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                <h2>Administradores</h2>
                <p>Gestiona los usuarios del sistema.</p>
                <span class="tile-action">Ver administradores <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        <?php } ?>
    </div>
</section>

    <!-- ============== FORMULARIO USUARIO ============== -->
    <div class="card card-form p-4 admin-anchor" id="admin-usuarios">
        <h4 class="section-title">
            <i class="fa-solid fa-<?= $dtOn ? 'user-pen' : 'user-plus' ?>"></i>
            <?= $dtOn ? 'Editar usuario' : 'Nuevo usuario' ?>
        </h4>

        <form action="home.php?pg=2&ope=save" method="POST" class="row g-3">
            <input type="hidden" name="iduser" value="<?= $dtOn ? (int) $dtOn['iduser'] : '' ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <!-- Documento -->
            <div class="col-md-4">
                <i class="fa-solid fa-hashtag"></i>
                <label class="form-label">Documento <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="docu" inputmode="numeric" required
                       placeholder="Ej: 1072658359"
                       value="<?= $dtOn ? htmlspecialchars($dtOn['docu'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <!-- Correo -->
            <div class="col-md-4">
                <i class="fa-solid fa-envelope"></i>
                <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="emailu" required
                       placeholder="Ej: usuario@correo.com"
                       value="<?= $dtOn ? htmlspecialchars($dtOn['emailu'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <!-- Teléfono -->
            <div class="col-md-4">
                <i class="fa-solid fa-phone"></i>
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="teleu"
                       placeholder="Ej: 3001234567"
                       value="<?= $dtOn ? htmlspecialchars($dtOn['teleu'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <!-- Nombres -->
            <div class="col-md-4">
                <i class="fa-solid fa-address-card"></i>
                <label class="form-label">Primer nombre <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="prinom" required
                       placeholder="Ej: Martin"
                       value="<?= $dtOn ? htmlspecialchars($dtOn['prinom'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <div class="col-md-4">
                <i class="fa-solid fa-address-card"></i>
                <label class="form-label">Segundo nombre</label>
                <input type="text" class="form-control" name="seconom"
                       value="<?= $dtOn ? htmlspecialchars($dtOn['seconom'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <!-- Apellidos -->
            <div class="col-md-4">
                <i class="fa-solid fa-user"></i>
                <label class="form-label">Primer apellido <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="priapel" required
                       placeholder="Ej: Cortes"
                       value="<?= $dtOn ? htmlspecialchars($dtOn['priapel'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <div class="col-md-4">
                <i class="fa-solid fa-user"></i>
                <label class="form-label">Segundo apellido</label>
                <input type="text" class="form-control" name="segapel"
                       value="<?= $dtOn && isset($dtOn['segapel']) ? htmlspecialchars($dtOn['segapel'], ENT_QUOTES, 'UTF-8') : '' ?>">
            </div>

            <!-- Contraseña -->
            <div class="col-md-4">
                <i class="fa-solid fa-lock"></i>
                <label class="form-label">
                    Contraseña <?= $dtOn ? '<small>(opcional)</small>' : '<span class="text-danger">*</span>' ?>
                </label>
                <input type="password" class="form-control" name="passusu" minlength="6"
                       autocomplete="new-password"
                       <?= $dtOn ? '' : 'required' ?>
                       placeholder="<?= $dtOn ? 'Deja vacío para no cambiarla' : 'Mínimo 6 caracteres' ?>">
            </div>

            <!-- Rol (perfil) -->
            <div class="col-md-4">
                <i class="fa-solid fa-user-shield"></i>
                <label class="form-label">Rol (perfil) <span class="text-danger">*</span></label>
                <select name="idperf" class="form-control form-select" required>
                    <option value="">Seleccionar rol...</option>
                    <?php if ($datPerf) { foreach ($datPerf as $perf) { ?>
                        <option value="<?= (int) $perf['idperf'] ?>"
                            <?= in_array((int) $perf['idperf'], $rolesUsuario, true) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($perf['nomperf'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php }} ?>
                </select>
            </div>

            <!-- Estado -->
            <div class="col-md-4">
                <i class="fa-solid fa-toggle-on"></i>
                <label class="form-label">Estado</label>
                <select name="estusr" class="form-control form-select">
                    <?php
                    $estActual = $dtOn ? (int) $dtOn['estusr'] : 1;
                    $estados = array(1 => 'Activo', 0 => 'Inactivo / Pendiente', 2 => 'Rechazado');
                    foreach ($estados as $valorEst => $textoEst) { ?>
                        <option value="<?= $valorEst ?>" <?= $estActual === $valorEst ? 'selected' : '' ?>>
                            <?= $textoEst ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Botones -->
            <div class="col-md-12 mt-4 text-end">
                <?php if ($dtOn) { ?>
                    <a href="home.php?pg=2" class="btn btn-secondary" aria-label="Cancelar edición">
                        <i class="fa-solid fa-xmark fa-xl"></i>
                    </a>
                <?php } ?>
                <button type="submit" class="btn btn-primary" aria-label="Guardar usuario">
                    <i class="fa-solid fa-floppy-disk fa-xl"></i>
                </button>
                <button type="reset" class="btn btn-accent" aria-label="Limpiar formulario">
                    <i class="fa-solid fa-trash fa-xl"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- ============== LISTADO DE USUARIOS ============== -->
    <div class="card card-form mt-4">
        <h5 class="mb-3">
            <i class="fa-solid fa-table-list"></i>
            Lista de usuarios
        </h5>
        <div class="table-responsive">
            <table id="mitabla" class="table table-striped">
                <thead>
                    <tr>
                        <th>Documento</th>
                        <th>Nombre Completo</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Rol(es)</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($datAll) { foreach ($datAll as $dt) { ?>
                        <tr>
                            <td><?= htmlspecialchars($dt['docu'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?= htmlspecialchars(trim($dt['prinom'] . ' ' . $dt['seconom'] . ' ' . $dt['priapel']), ENT_QUOTES, 'UTF-8') ?>
                            </td>
                            <td><?= htmlspecialchars($dt['emailu'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $dt['teleu'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if (!empty($dt['nomperf'])) { ?>
                                    <span class="badge bg-primary"><?= htmlspecialchars($dt['nomperf'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Sin rol</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if ((int) $dt['estusr'] === 1) { ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php } elseif ((int) $dt['estusr'] === 2) { ?>
                                    <span class="badge bg-danger">Rechazado</span>
                                <?php } else { ?>
                                    <span class="badge bg-secondary">Inactivo</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="home.php?pg=2&ope=edi&iduser=<?= (int) $dt['iduser'] ?>" title="editar"
                                   aria-label="Editar usuario <?= htmlspecialchars($dt['prinom'], ENT_QUOTES, 'UTF-8') ?>">
                                    <i class="fa-solid fa-pencil fa-2x"></i>
                                </a>
                                <form method="POST" action="home.php?pg=2&amp;ope=eli" class="d-inline"
                                      onsubmit="return confirm('¿Está seguro que desea eliminar este usuario?');">
                                    <input type="hidden" name="iduser" value="<?= (int) $dt['iduser'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-link p-0 text-danger" title="borrar"
                                            aria-label="Eliminar usuario <?= htmlspecialchars($dt['prinom'], ENT_QUOTES, 'UTF-8') ?>">
                                        <i class="fa-solid fa-trash-can fa-2x"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php }} else { ?>
                        <tr>
                            <td colspan="7">No hay usuarios registrados.</td>
                        </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Documento</th>
                        <th>Nombre Completo</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Rol(es)</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- ============== MATRIZ DE PAGINAS POR PERFIL ============== -->
    <div class="card card-form mt-4 admin-anchor" id="admin-permisos">
        <h5 class="section-title">
            <i class="fa-solid fa-table-cells"></i>
            Páginas que trabaja cada perfil
        </h5>
        <p class="mb-3">
            Marca las páginas disponibles para <strong>Cliente</strong>, <strong>Paseador</strong> y
            <strong>Admin</strong>. Las casillas sin marcar quedarán sin acceso para ese perfil.
        </p>

        <form action="home.php?pg=2&ope=savepag" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Página</th>
                            <?php if ($datPerf) { foreach ($datPerf as $perf) { ?>
                                <th class="text-center">
                                    <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
                                    <?= htmlspecialchars($perf['nomperf'], ENT_QUOTES, 'UTF-8') ?>
                                </th>
                            <?php }} ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($datPag) { foreach ($datPag as $pag) { ?>
                            <tr>
                                <td>
                                    <i class="<?= htmlspecialchars($pag['icopag'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i>
                                    <strong><?= htmlspecialchars($pag['titpag'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    <br>
                                    <small>
                                        <?= htmlspecialchars($pag['nompag'], ENT_QUOTES, 'UTF-8') ?> &nbsp;|&nbsp;
                                        <?= htmlspecialchars($pag['rutpag'], ENT_QUOTES, 'UTF-8') ?>
                                        <?php if ($pag['mostpag'] != '1') { ?>
                                            &nbsp;|&nbsp; <span class="badge bg-secondary">En preparación</span>
                                        <?php } ?>
                                    </small>
                                </td>
                                <?php if ($datPerf) { foreach ($datPerf as $perf) {
                                    $idp = (int) $perf['idperf'];
                                    $asignadas = isset($datMatriz[$idp]) ? $datMatriz[$idp] : array();
                                    $marcado = in_array((int) $pag['idpag'], $asignadas); ?>
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input"
                                               name="pagxper[<?= $idp ?>][]"
                                               value="<?= (int) $pag['idpag'] ?>"
                                               <?= $marcado ? 'checked' : '' ?>>
                                    </td>
                                <?php } } ?>
                            </tr>
                        <?php }} else { ?>
                            <tr>
                                <td colspan="4">No hay páginas registradas. Crea las páginas desde
                                    <a href="home.php?pg=23">Páginas</a>.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary" aria-label="Guardar páginas por perfil">
                    <i class="fa-solid fa-floppy-disk fa-xl"></i>
                    Guardar páginas por perfil
                </button>
            </div>
        </form>
    </div>
    <?php } ?>
</div>
