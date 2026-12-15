<?php

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../env.php';

use PHPMailer\PHPMailer\PHPMailer;

class mServMail
{
    public static function configurado()
    {
        if ((string) up_env('SERV_MAIL_DISABLED', '') === '1') {
            return false;
        }

        return self::valor(['SMTP_HOST', 'MAIL_HOST'], '') !== ''
            && self::valor(['SMTP_USER', 'MAIL_USER'], '') !== ''
            && self::valor(['SMTP_PASS', 'MAIL_PASS'], '') !== '';
    }

    public static function enviar($destino, $asunto, $html, $texto = '')
    {
        $destino = trim((string) $destino);
        if ($destino === '' || !filter_var($destino, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        if (!self::configurado()) {
            if ((string) up_env('SERV_MAIL_DISABLED', '') !== '1') {
                error_log('Correo de servicios no enviado: configuración SMTP incompleta.');
            }
            return false;
        }

        try {
            $host = self::valor(['SMTP_HOST', 'MAIL_HOST'], '');
            $puerto = (int) self::valor(['SMTP_PORT', 'MAIL_PORT'], 587);
            $usuario = self::valor(['SMTP_USER', 'MAIL_USER'], '');
            $clave = self::valor(['SMTP_PASS', 'MAIL_PASS'], '');
            $remitente = self::valor(['SMTP_FROM', 'MAIL_FROM', 'SMTP_USER', 'MAIL_USER'], $usuario);
            $nombreRemitente = self::valor(['SMTP_FROM_NAME', 'MAIL_FROM_NAME'], 'UrbanPaws');
            $seguridad = strtolower(trim((string) self::valor(['SMTP_ENCRYPTION', 'MAIL_ENCRYPTION'], '')));

            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->CharSet = 'UTF-8';
            $mail->Host = $host;
            $mail->SMTPAuth = true;
            $mail->Username = $usuario;
            $mail->Password = $clave;
            $mail->Port = $puerto > 0 ? $puerto : 587;

            if ($seguridad === 'none' || $seguridad === 'false') {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            } elseif ($seguridad === 'ssl' || $seguridad === 'smtps' || $mail->Port === 465) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->setFrom($remitente, $nombreRemitente);
            $mail->addAddress($destino);
            $mail->isHTML(true);
            $mail->Subject = (string) $asunto;
            $mail->Body = (string) $html;
            $mail->AltBody = $texto !== ''
                ? (string) $texto
                : trim(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>'], "\n", (string) $html)));

            $mail->send();
            return true;
        } catch (\Throwable $e) {
            $detalle = isset($mail) ? $mail->ErrorInfo : '';
            error_log('Error SMTP en servicios: ' . $e->getMessage() . ($detalle !== '' ? ' | ' . $detalle : ''));
            return false;
        }
    }

    private static function valor($claves, $porDefecto = '')
    {
        foreach ((array) $claves as $clave) {
            $valor = up_env($clave, null);
            if ($valor !== null && trim((string) $valor) !== '') {
                return trim((string) $valor);
            }
        }

        return $porDefecto;
    }
}
