<?php require_once("controllers/cfaclisfac.php"); ?>
<?php $h = function ($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }; ?>
<?php $money = function ($valor) { return '$ ' . number_format((float) $valor, 0, ',', '.'); }; ?>
<?php $fecha = function ($valor) { return $valor ? date('d/m/Y', strtotime((string) $valor)) : '—'; }; ?>
<?php
$valor = function ($clave) {
    return isset($_GET[$clave]) ? htmlspecialchars((string) $_GET[$clave], ENT_QUOTES, 'UTF-8') : '';
};
?>

<section class="container billing-page" style="padding: 2.5rem 1.5rem;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">

        <div>
            <h1 style="color: var(--brand-dark); font-size: 2rem; margin-bottom: .3rem;">
                Listado de Facturas
            </h1>

            <p style="color: var(--text-muted);">
                Historial y gestión de facturas generadas.
            </p>
        </div>

        <?php if (up_puede_ver(17)) { ?><a href="home.php?pg=17" class="btn btn-primary">
            <i class="fa-solid fa-circle-plus" aria-hidden="true"></i>
            Nueva factura
        </a><?php } ?>

    </div>

    <?php if ($errorFactura) { ?>
        <div class="alert alert-danger" role="alert"><?= $h($errorFactura) ?></div>
    <?php } ?>

    <section class="card" style="margin-bottom: 1.5rem;">
        <h2 class="section-title">
            <span class="icon-circle"><i class="fa-solid fa-filter" aria-hidden="true"></i></span>
            Filtros de búsqueda
        </h2>

        <form method="GET">
            <input type="hidden" name="pg" value="19">

            <div class="form-grid">
                <div>
                    <label class="form-label">Cliente</label>
                    <input type="text" name="cliente" class="input-control" placeholder="Buscar cliente" value="<?= $valor('cliente') ?>">
                </div>
                <div>
                    <label class="form-label">Estado</label>
                    <select name="estado" class="input-control">
                        <option value="">Todos</option>
                        <option value="pendiente" <?= (isset($_GET['estado']) && $_GET['estado'] === 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                        <option value="pagada" <?= (isset($_GET['estado']) && $_GET['estado'] === 'pagada') ? 'selected' : '' ?>>Pagada</option>
                        <option value="vencida" <?= (isset($_GET['estado']) && $_GET['estado'] === 'vencida') ? 'selected' : '' ?>>Vencida</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Fecha inicial</label>
                    <input type="date" name="fecha_inicio" class="input-control" value="<?= $valor('fecha_inicio') ?>">
                </div>
                <div>
                    <label class="form-label">Fecha final</label>
                    <input type="date" name="fecha_fin" class="input-control" value="<?= $valor('fecha_fin') ?>">
                </div>
                <div>
                    <label class="form-label">Monto mínimo</label>
                    <input type="number" name="monto_min" class="input-control" placeholder="$ 0" value="<?= $valor('monto_min') ?>">
                </div>
                <div>
                    <label class="form-label">Monto máximo</label>
                    <input type="number" name="monto_max" class="input-control" placeholder="$ 0" value="<?= $valor('monto_max') ?>">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: .75rem; margin-top: 1.25rem;">
                <a href="home.php?pg=19" class="btn btn-outline">
                    <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                    Limpiar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    Buscar
                </button>
            </div>
        </form>
    </section>

    <section class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; gap: 1rem; flex-wrap: wrap;">
            <h2 class="section-title" style="margin-bottom: 0;">
                <span class="icon-circle"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
                Facturas registradas
            </h2>
            <span style="color: var(--text-muted);"><?= (int) $totalRegistros ?> registro<?= $totalRegistros === 1 ? '' : 's' ?></span>
        </div>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Paseo</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($datAll) { foreach ($datAll as $dt) { ?>
                        <?php
                        $estiloEstado = 'background: #fee2e2; color: #dc2626;';
                        if ($dt['estado'] === 'Pagada') {
                            $estiloEstado = 'background: #d1fae5; color: #065f46;';
                        } elseif ($dt['estado'] === 'Pendiente') {
                            $estiloEstado = 'background: #fef3c7; color: #b45309;';
                        }
                        ?>
                        <tr>
                            <td><strong>#FAC-<?= str_pad((string) (int) $dt['idfac'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                            <td><?= $h($fecha($dt['fechfac'])) ?></td>
                            <td><?= $h($dt['cliente']) ?></td>
                            <td><?= $dt['idpas'] ? '#PAS-' . str_pad((string) (int) $dt['idpas'], 5, '0', STR_PAD_LEFT) : '—' ?></td>
                            <td><?= $h($money($dt['preciolin'])) ?></td>
                            <td><span class="badge" style="<?= $estiloEstado ?>"><?= $h(strtoupper($dt['estado'])) ?></span></td>
                            <td>
                                <div style="display: flex; gap: .4rem; flex-wrap: wrap;">
                                    <a href="home.php?pg=18&idfac=<?= (int) $dt['idfac'] ?>" class="btn btn-outline btn-sm" aria-label="Ver detalle de la factura">
                                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                    </a>
                                    <?php if ($dt['estado'] !== 'Pagada') { ?>
                                        <form method="POST" action="home.php?pg=19&ope=pagar&idfac=<?= (int) $dt['idfac'] ?>" onsubmit="return confirm('¿Marcar esta factura como pagada?');">
                                            <input type="hidden" name="csrf_token" value="<?= $h($csrfToken) ?>">
                                            <button type="submit" class="btn btn-primary btn-sm" aria-label="Marcar factura como pagada">
                                                <i class="fa-solid fa-check" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    <?php } ?>
                                </div>
                            </td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="7" style="text-align: center; color: var(--text-muted);">No hay facturas que coincidan con los filtros.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

</section>
