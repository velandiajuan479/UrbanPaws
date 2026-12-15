<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (!isset($_SESSION['iduser'])) {
    header('Location: index.php');
    exit;
}

$pasId = (int) $_SESSION['iduser'];
$pasNombre = trim((string) ($_SESSION['prinom'] ?? $_SESSION['nomusr'] ?? 'Paseador'));
$pasNombre = $pasNombre !== '' ? $pasNombre : 'Paseador';
$pasRol = trim((string) ($_SESSION['nomperf'] ?? ''));
if ($pasRol === '') {
    $pasRol = up_permisos()->getNombreRol();
}
$pasRol = $pasRol !== '' ? $pasRol : 'Paseador UrbanPaws';