<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

    require_once __DIR__ . '/../vendor/autoload.php';
    require_once __DIR__ . '/../models/config.php';
    require_once __DIR__ . '/../models/conexion.php';
    require_once __DIR__ . '/../models/mextolv.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // ====== CONFIGURA AQUÍ TUS CREDENCIALES SMTP (Gmail) ======
    $smtpHost      = 'smtp.gmail.com';
    $smtpPort      = 587;
    $smtpUser      = 'TU_CORREO@gmail.com';           // <-- RELLENAR con tu correo Gmail
    $smtpPass      = 'TU_CONTRASENA_DE_APLICACION';   // <-- RELLENAR con tu Contraseña de Aplicación
    $smtpFromEmail = 'TU_CORREO@gmail.com';           // <-- RELLENAR (normalmente el mismo correo)
    $smtpFromName  = 'UrbanPaws';
    $smtpSecure    = 'tls';
    $smtpDebug     = 0;
    // =========================================================

    $emailu = isset($_POST["emailu"]) && is_string($_POST["emailu"]) ? trim($_POST["emailu"]) : "";
    $ope    = isset($_POST["ope"]) ? $_POST["ope"] : "";

    $mcextolv = new mExtolv();
    $mensaje = "";
    $tipo_mensaje = "";

    $smtpConfigurado = strpos((string) $smtpUser, 'TU_CORREO') === false
        && strpos((string) $smtpPass, 'TU_CONTRASENA') === false
        && strpos((string) $smtpFromEmail, 'TU_CORREO') === false;

    $mensajeGenerico = "Si el correo está registrado, recibirás la clave temporal en unos minutos. Revisa tu carpeta de spam si no la ves.";

    if ($ope === "request_temporary_password") {
        if (!filter_var($emailu, FILTER_VALIDATE_EMAIL)) {
            $mensaje = "El correo electrónico no es válido.";
            $tipo_mensaje = "danger";
        } elseif (!$smtpConfigurado) {
            $mensaje = "El envío de correo no está configurado. Rellena las credenciales SMTP al inicio de cextolv.php.";
            $tipo_mensaje = "warning";
        } else {
            try {
                $mcextolv->setEmailu($emailu);
                $user = $mcextolv->getByEmail();

                if (!$user) {
                    $mensaje = $mensajeGenerico;
                    $tipo_mensaje = "success";
                } else {
                    $claveTemp = bin2hex(random_bytes(6));
                    $mcextolv->setIduser($user['iduser']);
                    $mcextolv->setClaveu(password_hash($claveTemp, PASSWORD_DEFAULT));
                    $mcextolv->setExpClave(date('Y-m-d H:i:s', strtotime('+30 minutes')));

                    if (!$mcextolv->saveClave()) {
                        $mensaje = "No se pudo generar la clave temporal. Inténtalo de nuevo.";
                        $tipo_mensaje = "danger";
                    } else {
                        $_SESSION['reset_emailu'] = $user['emailu'];

                        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
                        $host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';
                        if (!preg_match('/^[A-Za-z0-9.\-]+(?::[0-9]{1,5})?$/', $host)) {
                            $host = isset($_SERVER['SERVER_NAME']) ? (string) $_SERVER['SERVER_NAME'] : 'localhost';
                        }
                        $directorio = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', dirname((string) $_SERVER['SCRIPT_NAME'])) : '';
                        $basePath = $directorio === '/' || $directorio === '.' ? '' : rtrim($directorio, '/');
                        $enlace = ($https ? 'https' : 'http') . '://' . $host . $basePath . '/index.php?pg=30&emailu=' . urlencode($user['emailu']);

                        try {
                            $mail = new PHPMailer(true);
                            $mail->SMTPDebug = (int) $smtpDebug;
                            $mail->Debugoutput = 'error_log';
                            $mail->isSMTP();
                            $mail->Host = (string) $smtpHost;
                            $mail->SMTPAuth = true;
                            $mail->Username = (string) $smtpUser;
                            $mail->Password = (string) $smtpPass;
                            $mail->SMTPSecure = $smtpSecure === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : 'tls';
                            $mail->Port = (int) $smtpPort;
                            $mail->CharSet = 'UTF-8';
                            $mail->setFrom((string) $smtpFromEmail, (string) $smtpFromName);
                            $mail->addAddress((string) $user['emailu'], (string) $user['prinom']);
                            $mail->isHTML(true);
                            $mail->Subject = 'Clave temporal para restablecer tu contraseña';

                            $nombre = htmlspecialchars((string) $user['prinom'], ENT_QUOTES, 'UTF-8');
                            $claveHtml = htmlspecialchars($claveTemp, ENT_QUOTES, 'UTF-8');
                            $enlaceHtml = htmlspecialchars($enlace, ENT_QUOTES, 'UTF-8');

                            $mail->Body = '<p>Hola ' . $nombre . ',</p>'
                                . '<p>Recibimos una solicitud para restablecer tu contraseña en UrbanPaws.</p>'
                                . '<p><strong>Clave temporal:</strong> <code>' . $claveHtml . '</code></p>'
                                . '<p>También puedes continuar desde este enlace:</p>'
                                . '<p><a href="' . $enlaceHtml . '">Ir a cambiar contraseña</a></p>'
                                . '<p>La clave es válida durante 30 minutos. Si no solicitaste este cambio, ignora este mensaje.</p>';
                            $mail->AltBody = "Hola " . $user['prinom'] . ",\n\n"
                                . "Recibimos una solicitud para restablecer tu contraseña en UrbanPaws.\n\n"
                                . "Clave temporal: " . $claveTemp . "\n\n"
                                . "Continúa desde este enlace:\n" . $enlace . "\n\n"
                                . "La clave es válida durante 30 minutos. Si no solicitaste este cambio, ignora este mensaje.";

                            $mail->send();

                            $mensaje = $mensajeGenerico;
                            $tipo_mensaje = "success";
                        } catch (\Throwable $e) {
                            $detalleSmtp = isset($mail) ? $mail->ErrorInfo : 'PHPMailer no inicializado';
                            error_log('Error SMTP al enviar clave temporal: ' . $e->getMessage() . ' | ' . $detalleSmtp);
                            $mensaje = "No se pudo enviar el correo. Verifica las credenciales SMTP y vuelve a intentarlo.";
                            $tipo_mensaje = "danger";
                        }
                    }
                }
            } catch (\Throwable $e) {
                error_log('Error al solicitar clave temporal: ' . $e->getMessage());
                $mensaje = "Ocurrió un error al procesar la solicitud. Inténtalo más tarde.";
                $tipo_mensaje = "danger";
            }
        }
    }

    include __DIR__ . '/../views/vextolv.php';
?>
