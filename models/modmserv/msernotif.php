<?php

require_once __DIR__ . '/msermail.php';

class mServNotif
{
    public static function solicitud($paseo)
    {
        $paseador = self::nombre($paseo, 'paseador');
        $cliente = self::nombre($paseo, 'cliente');
        $mascota = self::texto($paseo['nommasc'] ?? '', 'la mascota');

        return self::enviar(
            $paseo['email_paseador'] ?? '',
            'Nueva solicitud de paseo en UrbanPaws',
            'Hola ' . $paseador . ',',
            'Recibiste una nueva solicitud de paseo de ' . $cliente . ' para ' . $mascota . '.',
            $paseo,
            'Ingresa a Solicitudes de paseo para aceptar o rechazar la solicitud.',
            14
        );
    }

    public static function estado($paseo, $estado)
    {
        $estado = (string) $estado === 'Terminado' ? 'Finalizado' : (string) $estado;
        $cliente = self::nombre($paseo, 'cliente');
        $paseador = self::nombre($paseo, 'paseador');

        switch ($estado) {
            case 'Aceptado':
                return self::enviar(
                    $paseo['email_cliente'] ?? '',
                    'Tu solicitud de paseo fue aceptada',
                    'Hola ' . $cliente . ',',
                    $paseador . ' aceptó tu solicitud de paseo.',
                    $paseo,
                    'Puedes revisar el detalle en Servicios.',
                    15
                );

            case 'Rechazado':
                return self::enviar(
                    $paseo['email_cliente'] ?? '',
                    'Tu solicitud de paseo fue rechazada',
                    'Hola ' . $cliente . ',',
                    $paseador . ' rechazó tu solicitud de paseo.',
                    $paseo,
                    'Puedes elegir otra ruta disponible y agendar un nuevo paseo.',
                    11
                );

            case 'Expirado':
                return self::enviar(
                    $paseo['email_cliente'] ?? '',
                    'Tu solicitud de paseo expiró',
                    'Hola ' . $cliente . ',',
                    'Tu solicitud de paseo expiró porque el paseador no respondió en los 30 minutos establecidos.',
                    $paseo,
                    'Puedes volver a agendar el paseo desde las rutas disponibles.',
                    11
                );

            case 'Finalizado':
                return self::enviar(
                    $paseo['email_cliente'] ?? '',
                    'Tu paseo fue finalizado',
                    'Hola ' . $cliente . ',',
                    $paseador . ' marcó el paseo como finalizado.',
                    $paseo,
                    'Gracias por usar UrbanPaws.',
                    15
                );
        }

        return false;
    }

    public static function cancelacion($paseo, $canceladoPor)
    {
        $canceladoPor = (int) $canceladoPor;
        $cliente = self::nombre($paseo, 'cliente');
        $paseador = self::nombre($paseo, 'paseador');
        $motivo = trim((string) ($paseo['motivo_cancelacion'] ?? ''));
        $extra = $motivo !== '' ? 'Motivo: ' . $motivo . '.' : '';

        if ($canceladoPor === (int) ($paseo['iduser'] ?? 0)) {
            return self::enviar(
                $paseo['email_paseador'] ?? '',
                'El cliente canceló un paseo',
                'Hola ' . $paseador . ',',
                $cliente . ' canceló el paseo.',
                $paseo,
                $extra,
                14
            );
        }

        $responsable = $canceladoPor === (int) ($paseo['idpaseador_real'] ?? 0)
            ? 'el paseador'
            : 'el administrador';

        return self::enviar(
            $paseo['email_cliente'] ?? '',
            'Tu paseo fue cancelado',
            'Hola ' . $cliente . ',',
            'El paseo fue cancelado por ' . $responsable . '.',
            $paseo,
            $extra,
            15
        );
    }

    private static function enviar($destino, $asunto, $saludo, $introduccion, $paseo, $nota = '', $pg = 15)
    {
        $detalle = [
            'Ruta: ' . self::texto($paseo['nomrut'] ?? '', 'Sin ruta'),
            'Mascota: ' . self::texto($paseo['nommasc'] ?? '', 'Sin mascota'),
            'Fecha: ' . self::fecha($paseo['inicio_programado'] ?? ''),
            'Precio: ' . self::precio($paseo['precio'] ?? 0),
        ];

        $enlace = self::enlace($pg);
        $html = '<p>' . self::h($saludo) . '</p>'
            . '<p>' . self::h($introduccion) . '</p>'
            . '<ul>';
        foreach ($detalle as $linea) {
            $html .= '<li>' . self::h($linea) . '</li>';
        }
        $html .= '</ul>';
        if ($nota !== '') {
            $html .= '<p>' . self::h($nota) . '</p>';
        }
        if ($enlace !== '') {
            $html .= '<p><a href="' . self::h($enlace) . '">Abrir UrbanPaws</a></p>';
        }
        $html .= '<p>UrbanPaws</p>';

        $texto = $saludo . "\n\n" . $introduccion . "\n\n"
            . implode("\n", $detalle) . "\n\n"
            . ($nota !== '' ? $nota . "\n\n" : '')
            . ($enlace !== '' ? $enlace . "\n\n" : '')
            . "UrbanPaws\n";

        return mServMail::enviar($destino, $asunto, $html, $texto);
    }

    private static function nombre($paseo, $tipo)
    {
        if ($tipo === 'paseador') {
            $nombre = trim((string) ($paseo['prinomps'] ?? '') . ' ' . (string) ($paseo['priapelps'] ?? ''));
            return $nombre !== '' ? $nombre : 'el paseador';
        }

        $nombre = trim((string) ($paseo['prinom'] ?? '') . ' ' . (string) ($paseo['priapel'] ?? ''));
        return $nombre !== '' ? $nombre : 'el cliente';
    }

    private static function texto($valor, $porDefecto)
    {
        $valor = trim((string) $valor);
        return $valor !== '' ? $valor : $porDefecto;
    }

    private static function fecha($valor)
    {
        if (empty($valor)) {
            return 'Por confirmar';
        }
        $marca = strtotime((string) $valor);
        return $marca ? date('d/m/Y H:i', $marca) : 'Por confirmar';
    }

    private static function precio($valor)
    {
        return '$' . number_format((float) $valor, 0, ',', '.');
    }

    private static function enlace($pg)
    {
        $base = rtrim(trim((string) up_env('APP_URL', '')), '/');
        return $base !== '' ? $base . '/home.php?pg=' . (int) $pg : '';
    }

    private static function h($valor)
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}
