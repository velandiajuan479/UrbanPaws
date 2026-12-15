<?php require_once("./controllers/modcpqr/cpqr.php"); ?>
<?php $h = function ($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }; ?>
<section class="container mb-5">
    <section style="padding: 3rem 0 2rem;">
        <div class="section-title">
            <i class="fa-solid fa-message fa-lg"></i>Radicar PQRSF
        </div>
        <p class="text-muted mb-0">Registra una petición, queja, reclamo, sugerencia o felicitación. Tu radicación queda asociada a tu cuenta.</p>
    </section>

    <?php if ($msgOk !== '') { ?>
        <div class="alert alert-success" role="alert"><?= $h($msgOk) ?></div>
    <?php } ?>
    <?php if ($msgErr !== '') { ?>
        <div class="alert alert-danger" role="alert"><?= $h($msgErr) ?></div>
    <?php } ?>

    <section class="form-grid">
        <form action="home.php?pg=21&ope=save" method="POST" class="card form-grid" id="formpqr">
            <input type="hidden" name="csrf_token" value="<?= $h($csrfTokenPqr) ?>">

            <div class="form-row row g-3">
                <div class="col-md-6 form-group">
                    <label for="tippqr">Tipo de PQRSF <span class="text-danger">*</span></label>
                    <select name="tippqr" id="tippqr" class="form-select" required>
                        <option value="">Selecciona una opción</option>
                        <?php foreach ($tiposPqr AS $tipo) { ?>
                            <option value="<?= $h($tipo['codval']) ?>"><?= $h($tipo['codval']) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label for="fechpqr">Fecha de radicación</label>
                    <input type="text" id="fechpqr" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                </div>
            </div>

            <div class="form-row row g-3">
                <div class="col-12 form-group">
                    <label for="descpqr">Descripción <span class="text-danger">*</span></label>
                    <textarea name="descpqr" id="descpqr" class="form-control" rows="6" minlength="10" maxlength="2000" required placeholder="Cuéntanos con detalle el motivo de tu PQRSF..."></textarea>
                    <div class="form-text text-muted small">Mínimo 10 caracteres. Máximo 2000 caracteres.</div>
                </div>
            </div>

            <div class="form-row row g-3">
                <div class="col-12">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="home.php?pg=1" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-dark">
                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Enviar PQRSF
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <section class="mt-4">
        <h2 class="section-title">
            <i class="fa-solid fa-clock-rotate-left fa-lg"></i>Mis PQRSF
        </h2>
        <div class="card p-3">
            <div class="table-responsive">
                <table id="mitabla" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($datPqr) { foreach ($datPqr AS $dt) { ?>
                        <tr>
                            <td><?= $h($dt['fechpqr']) ?></td>
                            <td><span class="badge bg-secondary"><?= $h($dt['tippqr']) ?></span></td>
                            <td><?= nl2br($h($dt['descpqr'])) ?></td>
                        </tr>
                        <?php }} ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</section>