    </div>
</main>
<footer class="footer">
    <div class="page-shell footer-bottom">
        <span>© <?= date('Y') ?> <a href="home.php?pg=1">UrbanPaws</a>. Cuidado en cada paso.</span>
        <span>Hecho con <i class="fa-solid fa-heart" aria-hidden="true"></i> en Colombia</span>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/app.js"></script>
<?php if (!empty($needsMap) && !empty($googleMapsKey)) { ?>
    <?php
    $mapsUrl = 'https://maps.googleapis.com/maps/api/js?key=' . rawurlencode($googleMapsKey)
        . '&libraries=places,routes&loading=async&callback=upInitServMap';
    ?>
    <script>window.URBANPAWS_MAPS = <?= json_encode(['key' => $googleMapsKey], JSON_UNESCAPED_SLASHES) ?>;</script>
    <script src="js/serv-map.js"></script>
    <?php if ((int) $pg === 11) { ?>
        <script src="js/serv-routes-map.js"></script>
    <?php } elseif ((int) $pg === 12) { ?>
        <script src="js/serv-route-editor.js"></script>
    <?php } ?>
    <script async defer src="<?= htmlspecialchars($mapsUrl, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php } ?>
