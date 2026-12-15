<?php require_once("controllers/cfacrepfac.php"); ?>
<?php $h = function ($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }; ?>
<?php $money = function ($valor) { return '$ ' . number_format((float) $valor, 0, ',', '.'); }; ?>
<?php
$resumen = is_array($datResumen) ? $datResumen : [];
$maxPeriodo = 0;
foreach ($datPeriodo as $fila) {
    $maxPeriodo = max($maxPeriodo, (float) $fila['total_facturado']);
}
$totalEstado = 0;
foreach ($datEstado as $fila) {
    $totalEstado += (int) $fila['cantidad'];
}
$meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
$mesesLargos = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$colorEstado = [
    'Pagada' => '#10b981',
    'Pendiente' => '#f59e0b',
    'Vencida' => '#ef4444',
];
?>

<section class="container billing-page" style="padding: 2.5rem 1.5rem;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; gap: 1rem; flex-wrap: wrap;">
        <div>
            <h1 style="color: var(--brand-dark); font-size: 2rem; margin-bottom: .3rem;">Reporte de Facturas</h1>
            <p style="color: var(--text-muted);">Análisis financiero de facturación, ingresos y estados de cuenta.</p>
        </div>
        <div style="display: flex; gap: .7rem;">
            <button type="button" class="btn btn-outline" onclick="window.print()">
                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                PDF
            </button>
            <button type="button" class="btn btn-primary" onclick="exportarReporteExcel()">
                <i class="fa-solid fa-file-excel" aria-hidden="true"></i>
                Excel
            </button>
        </div>
    </div>

    <section class="card" style="margin-bottom: 1.5rem;">
        <h2 class="section-title">
            <span class="icon-circle"><i class="fa-solid fa-filter" aria-hidden="true"></i></span>
            Parámetros del reporte
        </h2>

        <form method="GET">
            <input type="hidden" name="pg" value="20">
            <div class="form-grid">
                <div>
                    <label class="form-label">Fecha inicial</label>
                    <input type="date" name="fecha_inicio" class="input-control" value="<?= isset($_GET['fecha_inicio']) ? $h($_GET['fecha_inicio']) : '' ?>">
                </div>
                <div>
                    <label class="form-label">Fecha final</label>
                    <input type="date" name="fecha_fin" class="input-control" value="<?= isset($_GET['fecha_fin']) ? $h($_GET['fecha_fin']) : '' ?>">
                </div>
                <div>
                    <label class="form-label">Estado de pago</label>
                    <select name="estado" class="input-control">
                        <option value="">Todos los estados</option>
                        <option value="pagada" <?= (isset($_GET['estado']) && $_GET['estado'] === 'pagada') ? 'selected' : '' ?>>Pagada</option>
                        <option value="pendiente" <?= (isset($_GET['estado']) && $_GET['estado'] === 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                        <option value="vencida" <?= (isset($_GET['estado']) && $_GET['estado'] === 'vencida') ? 'selected' : '' ?>>Vencida</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Cliente</label>
                    <input type="text" name="cliente" class="input-control" placeholder="Nombre del cliente" value="<?= isset($_GET['cliente']) ? $h($_GET['cliente']) : '' ?>">
                </div>
            </div>

            <div style="display: flex; gap: .75rem; justify-content: flex-end; margin-top: 1.25rem;">
                <a href="home.php?pg=20" class="btn btn-outline">
                    <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                    Limpiar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
                    Generar reporte
                </button>
            </div>
        </form>
    </section>

    <section style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; margin-bottom: 1.5rem;">
        <div class="card" style="padding: 1.4rem;">
            <span style="color: var(--text-muted); font-size: .85rem;">Total facturado</span>
            <h2 style="color: var(--brand-dark); margin-top: .4rem;"><?= $h($money($resumen['total_facturado'] ?? 0)) ?></h2>
        </div>
        <div class="card" style="padding: 1.4rem;">
            <span style="color: var(--text-muted); font-size: .85rem;">Facturas pagadas</span>
            <h2 style="margin-top: .4rem;"><?= $h($money($resumen['total_pagado'] ?? 0)) ?></h2>
        </div>
        <div class="card" style="padding: 1.4rem;">
            <span style="color: var(--text-muted); font-size: .85rem;">Pendiente de pago</span>
            <h2 style="margin-top: .4rem;"><?= $h($money($resumen['total_pendiente'] ?? 0)) ?></h2>
        </div>
        <div class="card" style="padding: 1.4rem;">
            <span style="color: var(--text-muted); font-size: .85rem;">Facturas vencidas</span>
            <h2 style="margin-top: .4rem;"><?= $h($money($resumen['total_vencido'] ?? 0)) ?></h2>
        </div>
    </section>

    <section style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
        <div class="card">
            <h2 class="section-title">
                <span class="icon-circle"><i class="fa-solid fa-chart-column" aria-hidden="true"></i></span>
                Ingresos por periodo
            </h2>

            <?php if ($datPeriodo) { ?>
                <div style="height: 280px; display: flex; align-items: end; justify-content: space-around; gap: 1rem; border-bottom: 1px solid #d1d5db; padding: 1rem;">
                    <?php foreach ($datPeriodo as $fila) { ?>
                        <?php $altura = $maxPeriodo > 0 ? max(4, round(((float) $fila['total_facturado'] / $maxPeriodo) * 100)) : 4; ?>
                        <div title="<?= $h($money($fila['total_facturado'])) ?>" style="height: <?= (int) $altura ?>%; width: 12%; background: var(--brand-primary); border-radius: 6px 6px 0 0;"></div>
                    <?php } ?>
                </div>
                <div style="display: flex; justify-content: space-around; color: var(--text-muted); font-size: .8rem; margin-top: .6rem; flex-wrap: wrap;">
                    <?php foreach ($datPeriodo as $fila) { ?>
                        <?php
                        $partes = explode('-', (string) $fila['periodo']);
                        $indice = isset($partes[1]) ? (int) $partes[1] - 1 : 0;
                        ?>
                        <span><?= $h($meses[$indice] ?? $fila['periodo']) ?></span>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p style="color: var(--text-muted);">No hay ingresos registrados para los filtros seleccionados.</p>
            <?php } ?>
        </div>

        <div class="card">
            <h2 class="section-title">
                <span class="icon-circle"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i></span>
                Estado de facturación
            </h2>

            <?php if ($datEstado) { ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php foreach ($datEstado as $fila) { ?>
                        <?php
                        $porcentaje = $totalEstado > 0 ? round(((int) $fila['cantidad'] / $totalEstado) * 100) : 0;
                        $color = isset($colorEstado[$fila['estado']]) ? $colorEstado[$fila['estado']] : '#6b7280';
                        ?>
                        <div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: .4rem;">
                                <span><?= $h($fila['estado']) ?></span>
                                <strong><?= (int) $porcentaje ?>%</strong>
                            </div>
                            <div style="height: 10px; background: #e5e7eb; border-radius: 10px;">
                                <div style="height: 100%; width: <?= (int) $porcentaje ?>%; background: <?= $color ?>; border-radius: 10px;"></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <p style="color: var(--text-muted);">No hay estados registrados para los filtros seleccionados.</p>
            <?php } ?>
        </div>
    </section>

    <section class="card">
        <h2 class="section-title">
            <span class="icon-circle"><i class="fa-solid fa-table" aria-hidden="true"></i></span>
            Resumen financiero por periodo
        </h2>

        <div class="table-wrapper">
            <table class="data-table" id="reporteFacturas">
                <thead>
                    <tr>
                        <th>Periodo</th>
                        <th>Facturas</th>
                        <th>Pagadas</th>
                        <th>Pendientes</th>
                        <th>Vencidas</th>
                        <th>Total facturado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($datPeriodo) { foreach ($datPeriodo as $fila) { ?>
                        <tr>
                            <?php
                            $partesPeriodo = explode('-', (string) $fila['periodo']);
                            $indiceMes = isset($partesPeriodo[1]) ? (int) $partesPeriodo[1] - 1 : 0;
                            ?>
                            <td><?= $h($mesesLargos[$indiceMes] ?? $fila['periodo']) ?> <?= $h($partesPeriodo[0] ?? '') ?></td>
                            <td><?= (int) $fila['cantidad_facturas'] ?></td>
                            <td><?= (int) $fila['cant_pagadas'] ?></td>
                            <td><?= (int) $fila['cant_pendientes'] ?></td>
                            <td><?= (int) $fila['cant_vencidas'] ?></td>
                            <td><?= $h($money($fila['total_facturado'])) ?></td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No hay datos para el reporte.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card" style="margin-top: 1.5rem;">
        <h2 class="section-title">
            <span class="icon-circle"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
            Facturas del reporte
        </h2>

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Factura</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Total</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($datFacturas) { foreach ($datFacturas as $fila) { ?>
                        <tr>
                            <td>#FAC-<?= str_pad((string) (int) $fila['idfac'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td><?= $h(date('d/m/Y', strtotime((string) $fila['fechfac']))) ?></td>
                            <td><?= $h($fila['cliente']) ?></td>
                            <td><?= $h($money($fila['preciolin'])) ?></td>
                            <td><?= $h($fila['estado']) ?></td>
                        </tr>
                    <?php } } else { ?>
                        <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No hay facturas para los filtros seleccionados.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

</section>

<script>
function exportarReporteExcel() {
    const tabla = document.getElementById('reporteFacturas');
    if (!tabla) return;

    const filas = Array.from(tabla.querySelectorAll('tr')).map(function (fila) {
        return Array.from(fila.querySelectorAll('th, td')).map(function (celda) {
            return '"' + celda.textContent.trim().replace(/"/g, '""') + '"';
        }).join(',');
    });

    const blob = new Blob(['\ufeff' + filas.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const enlace = document.createElement('a');
    enlace.href = URL.createObjectURL(blob);
    enlace.download = 'reporte_facturas.csv';
    document.body.appendChild(enlace);
    enlace.click();
    document.body.removeChild(enlace);
    URL.revokeObjectURL(enlace.href);
}
</script>
