<?php
    use PHPMailer\PHPMailer\PHPMailer;

    require_once __DIR__ . '/../vendor/autoload.php';
    require_once __DIR__ . '/../models/config.php';
    require_once("models/mextolv.php");

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $emailu = isset($_POST["emailu"]) && is_string($_POST["emailu"]) ? trim($_POST["emailu"]) : "";
    $ope    = isset($_POST["ope"]) ? $_POST["ope"] : "";

    $mcextolv = new mExtolv();
    $mensaje = "";
    $tipo_mensaje = "";
    $smtpConfigurado = SMTP_USER !== 'tu-correo@gmail.com' && SMTP_PASS !== 'tu-password-de-aplicacion';

    if($ope === "request_temporary_password"){
        $mensaje = "Si el correo está registrado, recibirá las instrucciones en unos minutos. Revise su carpeta de spam si no las ve.";
        $tipo_mensaje = "success";

        if(filter_var($emailu, FILTER_VALIDATE_EMAIL)){
            try {
                $mcextolv->setEmailu($emailu);
                $user = $mcextolv->getByEmail();

                if($user && !$smtpConfigurado){
                    error_log('SMTP no configurado: completar SMTP_USER y SMTP_PASS en models/config.php.');
                } elseif($user){
                    $claveTemp = bin2hex(random_bytes(6));
                    $expClave = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                    $mcextolv->setIduser($user['iduser']);
                    $mcextolv->setClaveu(password_hash($claveTemp, PASSWORD_DEFAULT));
                    $mcextolv->setExpClave($expClave);

                    if($mcextolv->saveClave()){
                        $_SESSION['reset_emailu'] = $user['emailu'];

                        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
                        $host = isset($_SERVER['HTTP_HOST']) ? (string) $_SERVER['HTTP_HOST'] : 'localhost';
                        if(!preg_match('/^[A-Za-z0-9.\-]+(?::[0-9]{1,5})?$/', $host)){
                            $host = isset($_SERVER['SERVER_NAME']) ? (string) $_SERVER['SERVER_NAME'] : 'localhost';
                        }
                        $directorio = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', dirname((string) $_SERVER['SCRIPT_NAME'])) : '';
                        $basePath = $directorio === '/' || $directorio === '.' ? '' : rtrim($directorio, '/');
                        $enlace = ($https ? 'https' : 'http') . '://' . $host . $basePath . '/index.php?pg=30&emailu=' . urlencode($user['emailu']);

                        try {
                            $mail = new PHPMailer(true);
                            $seguro = strtolower((string) SMTP_SECURE);
                            $mail->SMTPDebug = (int) SMTP_DEBUG;
                            $mail->Debugoutput = 'error_log';
                            $mail->isSMTP();
                            $mail->Host = (string) SMTP_HOST;
                            $mail->SMTPAuth = true;
                            $mail->Username = (string) SMTP_USER;
                            $mail->Password = (string) SMTP_PASS;
                            $mail->SMTPSecure = $seguro === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
                            $mail->Port = (int) SMTP_PORT;
                            $mail->CharSet = 'UTF-8';
                            $mail->setFrom((string) SMTP_FROM_EMAIL, (string) SMTP_FROM_NAME);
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
                                . '<p><a href="' . $enlaceHtml . '">Restablecer contraseña</a></p>'
                                . '<p>La clave es válida durante 30 minutos. Si no solicitaste este cambio, ignora este mensaje.</p>';
                            $mail->AltBody = "Hola " . $user['prinom'] . ",\n\n"
                                . "Recibimos una solicitud para restablecer tu contraseña en UrbanPaws.\n\n"
                                . "Clave temporal: " . $claveTemp . "\n\n"
                                . "Continúa desde este enlace:\n" . $enlace . "\n\n"
                                . "La clave es válida durante 30 minutos. Si no solicitaste este cambio, ignora este mensaje.";

                            $mail->send();
                        } catch (\Throwable $e) {
                            error_log('Error SMTP al enviar clave temporal: ' . (isset($mail) ? $mail->ErrorInfo : 'PHPMailer no inicializado'));
                        }
                    } else {
                        error_log('Error al guardar clave temporal.');
                    }
                }
            } catch (\Throwable $e) {
                error_log('Error de base de datos al solicitar clave temporal.');
            }
        }
    }

    include("views/vextolv.php");
?>
