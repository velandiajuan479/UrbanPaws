<?php
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

    require_once __DIR__ . '/../vendor/autoload.php';
    require_once __DIR__ . '/../models/mextolv.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // ================== CONFIGURACIÓN SMTP (GMAIL) ==================
    // Reemplaza por tu correo Gmail y tu Contraseña de Aplicación (16 caracteres).
    $smtpUser      = 'tu_correo@gmail.com';
    $smtpPass      = 'tu_app_password';
    $smtpFromEmail = 'tu_correo@gmail.com';
    $smtpFromName  = 'UrbanPaws';
    // ===============================================================

    $emailu = isset($_POST["emailu"]) && is_string($_POST["emailu"]) ? trim($_POST["emailu"]) : "";
    $ope    = isset($_POST["ope"]) ? $_POST["ope"] : "";

    $mcextolv = new mExtolv();
    $mensaje = "";
    $tipo_mensaje = "";

    $smtpConfigurado = $smtpUser !== 'tu_correo@gmail.com' && $smtpPass !== 'tu_app_password';
    $mensajeGenerico = "Si el correo está registrado, recibirás la clave temporal en unos minutos. Revisa tu carpeta de spam si no la ves.";

    if ($ope === "request_temporary_password") {
        if (!filter_var($emailu, FILTER_VALIDATE_EMAIL)) {
            $mensaje = "El correo electrónico no es válido.";
            $tipo_mensaje = "danger";
        } elseif (!$smtpConfigurado) {
            $mensaje = "El envío de correo no está configurado. Reemplaza tu_correo@gmail.com y tu_app_password en cextolv.php.";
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

                        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                        $host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';
                        $directorio = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', dirname((string) $_SERVER['SCRIPT_NAME'])) : '';
                        $basePath = $directorio === '/' || $directorio === '.' ? '' : rtrim($directorio, '/');
                        $enlace = $scheme . '://' . $host . $basePath . '/index.php?pg=30&emailu=' . urlencode($user['emailu']);

                        try {
                            $mail = new PHPMailer(true);
                            $mail->isSMTP();
                            $mail->CharSet = 'UTF-8';
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = $smtpUser;
                            $mail->Password = $smtpPass;
                            $mail->SMTPSecure = 'tls';
                            $mail->Port = 587;
                            $mail->setFrom($smtpFromEmail, $smtpFromName);
                            $mail->addAddress((string) $user['emailu'], (string) $user['prinom']);
                            $mail->isHTML(true);
                            $mail->Subject = 'Clave temporal para restablecer tu contraseña';

                            $nombre = htmlspecialchars((string) $user['prinom'], ENT_QUOTES, 'UTF-8');
                            $claveHtml = htmlspecialchars($claveTemp, ENT_QUOTES, 'UTF-8');
                            $enlaceHtml = htmlspecialchars($enlace, ENT_QUOTES, 'UTF-8');

                            $mail->Body = '<p>Hola ' . $nombre . ',</p>'
                                . '<p>Recibimos una solicitud para restablecer tu contraseña en UrbanPaws.</p>'
                                . '<p><strong>Clave temporal:</strong> <code>' . $claveHtml . '</code></p>'
                                . '<p><a href="' . $enlaceHtml . '" style="display:inline-block;padding:10px 18px;background:#20372d;color:#ffffff;text-decoration:none;border-radius:6px;">Ir a cambiar contraseña</a></p>'
                                . '<p>La clave es válida durante 30 minutos. Si no solicitaste este cambio, ignora este mensaje.</p>';
                            $mail->AltBody = "Hola " . $user['prinom'] . ",\n\n"
                                . "Clave temporal: " . $claveTemp . "\n\n"
                                . "Cambia tu contraseña aquí: " . $enlace . "\n\n"
                                . "La clave es válida durante 30 minutos.";

                            $mail->send();

                            $mensaje = $mensajeGenerico;
                            $tipo_mensaje = "success";
                        } catch (\Throwable $e) {
                            $detalleSmtp = isset($mail) ? $mail->ErrorInfo : 'PHPMailer no inicializado';
                            error_log('Error SMTP al enviar clave temporal: ' . $e->getMessage() . ' | ' . $detalleSmtp);
                            $mensaje = "No se pudo enviar el correo. Verifica tus credenciales SMTP de Gmail.";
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
