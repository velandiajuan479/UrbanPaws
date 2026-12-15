<?php
// Entrega el certificado de antecedentes solo a quien puede validar paseadores (pg=6).
require_once '../models/helpers.php';
require_once '../models/musuperm.php';
require_once '../models/mmasarchivo.php';
require_once '../models/musuval.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
if (empty($_SESSION['iduser'])) { header('Location: ../index.php'); exit(); }
if (!up_puede_ver(6)) { http_response_code(403); exit('Acceso denegado.'); }

$cert = (new mUsuVal())->getCertificado((int) ($_GET['idcert'] ?? 0));
if (!$cert || !mMasArchivo::existe($cert['archivo'])) { http_response_code(404); exit('Archivo no encontrado.'); }

$abs  = mMasArchivo::rutaAbsoluta($cert['archivo']);
$ext  = strtolower(pathinfo($abs, PATHINFO_EXTENSION));
$mime = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'png' => 'image/png'][$ext] ?? 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($abs));
header('Content-Disposition: inline; filename="certificado.' . $ext . '"');
header('X-Content-Type-Options: nosniff');
readfile($abs);
exit();