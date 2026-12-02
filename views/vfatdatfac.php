<?php require_once("controllers/cfatdatfac.php"); ?>
<?php $h = function ($valor) { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }; ?>
<?php $money = function ($valor) { return '$ ' . number_format((float) $valor, 0, ',', '.'); }; ?>
<?php $fecha = function ($valor) { return $valor ? date('d/m/Y', strtotime((string) $valor)) : '—'; }; ?>

<section class="container billing-page" style="padding: 2.5rem 1.5rem;">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; gap: 1rem; flex-wrap: wrap;">
        <div>
            <h1 style="color: var(--brand-dark); font-size: 2rem; margin-bottom: .3rem;">Detalle de Factura</h1>
            <p style="color: var(--text-muted);">Información real de lo que se le cobra al cliente por el paseo finalizado.</p>
        </div>
        <div style="display: flex; gap: .7rem; flex-wrap: wrap;">
            <a href="home.php?pg=19" class="btn btn-outline">
                <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
                Listado
            </a>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>
                Descargar factura
            </button>
        </div>
    </div>

    <?php if ($datFacturas) { ?>
        <section class="card" style="margin-bottom: 1.5rem;">
            <form method="GET">
                <input type="hidden" name="pg" value="18">
                <div style="display: flex; gap: .75rem; align-items: end; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 240px;">
                        <label class="form-label">Seleccionar factura</label>
                        <select name="idfac" class="input-control">
                            <?php foreach ($datFacturas as $item) { ?>
                                <option value="<?= (int) $item['idfac'] ?>" <?= (int) $item['idfac'] === $idfac ? 'selected' : '' ?>>
                                    #FAC-<?= str_pad((string) (int) $item['idfac'], 5, '0', STR_PAD_LEFT) ?> · <?= $h($item['cliente']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        Consultar
                    </button>
                </div>
            </form>
        </section>
    <?php } ?>

    <?php if (!$dtFactura) { ?>
        <section class="card" style="text-align: center; padding: 3rem 1.5rem;">
            <span class="icon-circle" style="margin: 0 auto 1rem;"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
            <h2>No hay facturas para mostrar</h2>
            <p style="color: var(--text-muted);">Las facturas se generan al finalizar un paseo aceptado.</p>
        </section>
    <?php } else { ?>
        <?php
        $estiloEstado = 'background: #fee2e2; color: #dc2626;';
        if ($dtFactura['estado'] === 'Pagada') {
            $estiloEstado = 'background: #d1fae5; color: #065f46;';
        } elseif ($dtFactura['estado'] === 'Pendiente') {
            $estiloEstado = 'background: #fef3c7; color: #b45309;';
        }
        ?>

        <section class="card" style="margin-bottom: 1.5rem;">
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem;">
                <div>
                    <span class="form-label">Número de factura</span>
                    <strong>#FAC-<?= str_pad((string) (int) $dtFactura['idfac'], 5, '0', STR_PAD_LEFT) ?></strong>
                </div>
                <div>
                    <span class="form-label">Fecha</span>
                    <strong><?= $h($fecha($dtFactura['fechfac'])) ?></strong>
                </div>
                <div>
                    <span class="form-label">Cliente</span>
                    <strong><?= $h($dtFactura['cliente']) ?></strong>
                </div>
                <div>
                    <span class="form-label">Estado</span>
                    <span class="badge" style="<?= $estiloEstado ?>"><?= $h(strtoupper($dtFactura['estado'])) ?></span>
                </div>
            </div>
        </section>

        <section class="card">
            <h2 class="section-title">
                <span class="icon-circle"><i class="fa-solid fa-list-ul" aria-hidden="true"></i></span>
                Conceptos de la factura
            </h2>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Servicio</th>
                            <th>Mascota</th>
                            <th>Ruta</th>
                            <th>Tiempo</th>
                            <th>Subtotal</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($datDetalle) { foreach ($datDetalle as $linea) { ?>
                            <tr>
                                <td><?= $h($linea['servicio'] ?: 'Paseo') ?></td>
                                <td><?= $h($linea['mascota'] ?: '—') ?></td>
                                <td><?= $h($linea['ruta'] ?: '—') ?></td>
                                <td><?= $h($linea['timpfin'] ?: '—') ?></td>
                                <td><?= $h($money($linea['subtotal'])) ?></td>
                                <td><strong><?= $h($money($linea['subtotal'])) ?></strong></td>
                            </tr>
                        <?php } } else { ?>
                            <tr><td colspan="6" style="text-align: center; color: var(--text-muted);">No hay conceptos asociados a esta factura.</td></tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 1.5rem;">
                <div style="width: 320px;">
                    <div style="display: flex; justify-content: space-between; padding: .7rem 0;">
                        <span>Subtotal</span>
                        <strong><?= $h($money($subtotalDetalle)) ?></strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 1rem; margin-top: .5rem; background: var(--brand-dark); color: white; border-radius: 8px;">
                        <strong>TOTAL</strong>
                        <strong><?= $h($money($dtFactura['preciolin'])) ?> COP</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="card" style="margin-top: 1.5rem;">
            <h2 class="section-title">
                <span class="icon-circle"><i class="fa-solid fa-message" aria-hidden="true"></i></span>
                Observaciones
            </h2>
            <p style="color: var(--text-muted);"><?= $h($dtFactura['comenfac'] ?: 'Sin observaciones registradas.') ?></p>
        </section>
    <?php } ?>

</section>
