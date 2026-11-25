<?php
$host = "sql208.infinityfree.com"; // Cambiar por la url/usuario del hosting cuando sea necesario
$bd = "if0_43245127_urbanpaws";
$pass = "KsSSGXz7enPB"; //Poner pass del hosting cuando sea necesario
$user = "if0_43245127"; // Cambiar por el usuario del hosting cuando sea necesario

if (!defined('SMTP_HOST')) define('SMTP_HOST', 'smtp-relay.brevo.com');
if (!defined('SMTP_PORT')) define('SMTP_PORT', 587);
if (!defined('SMTP_USER')) define('SMTP_USER', 'tu-smtp-login@smtp-brevo.com');
if (!defined('SMTP_PASS')) define('SMTP_PASS', 'tu-smtp-key');
if (!defined('SMTP_FROM_EMAIL')) define('SMTP_FROM_EMAIL', 'tu-correo-verificado@ejemplo.com');
if (!defined('SMTP_FROM_NAME')) define('SMTP_FROM_NAME', 'UrbanPaws');
if (!defined('SMTP_SECURE')) define('SMTP_SECURE', 'tls');
if (!defined('SMTP_DEBUG')) define('SMTP_DEBUG', 2);
?>
