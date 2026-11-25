<?php
    require_once __DIR__ . '/../models/mextreccon.php';

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $emailuGet = isset($_GET["emailu"]) && is_string($_GET["emailu"]) ? trim($_GET["emailu"]) : "";
    if($emailuGet !== ""){
        $_SESSION['reset_emailu'] = $emailuGet;
    }
    $emailuSesion = isset($_SESSION['reset_emailu']) && is_string($_SESSION['reset_emailu']) ? $_SESSION['reset_emailu'] : "";
    $emailu = isset($_POST["emailu"]) && is_string($_POST["emailu"]) ? trim($_POST["emailu"]) : ($emailuGet !== "" ? $emailuGet : $emailuSesion);
    if($emailu !== ""){
        $_SESSION['reset_emailu'] = $emailu;
    }
    $clave_temp = isset($_POST["clave_temp"]) && is_string($_POST["clave_temp"]) ? trim($_POST["clave_temp"]) : "";
    $nueva_pass = isset($_POST["nueva_pass"]) && is_string($_POST["nueva_pass"]) ? trim($_POST["nueva_pass"]) : "";
    $confirm_pass = isset($_POST["confirm_pass"]) && is_string($_POST["confirm_pass"]) ? trim($_POST["confirm_pass"]) : "";
    $ope = isset($_POST["ope"]) ? $_POST["ope"] : "";

    $mcextreccon = new mExtreccon();
    $mensaje = "";
    $tipo_mensaje = "";

    // Validación temprana: si llega emailu por GET/sesión y la clave ya fue usada o venció
    if ($emailu !== "" && $ope !== "reset_password" && filter_var($emailu, FILTER_VALIDATE_EMAIL)) {
        try {
            $mcextreccon->setEmailu($emailu);
            $userTmp = $mcextreccon->getByEmail();
            if (!$userTmp || empty($userTmp['claveu']) || empty($userTmp['exp_clave']) || strtotime($userTmp['exp_clave']) < time()) {
                $mensaje = "La clave temporal ya fue usada o ha expirado. Solicita una nueva.";
                $tipo_mensaje = "danger";
            }
        } catch (\Throwable $e) {
            error_log('Error al validar clave temporal temprana.');
        }
    }

    if($ope === "reset_password"){
        if(!filter_var($emailu, FILTER_VALIDATE_EMAIL)){
            $mensaje = "El correo electrónico no es válido.";
            $tipo_mensaje = "danger";
        } elseif($clave_temp === ""){
            $mensaje = "Ingresa la clave temporal que recibiste por correo.";
            $tipo_mensaje = "danger";
        } elseif($nueva_pass !== $confirm_pass){
            $mensaje = "Las contraseñas no coinciden.";
            $tipo_mensaje = "danger";
        } elseif(strlen($nueva_pass) < 8){
            $mensaje = "La nueva contraseña debe tener al menos 8 caracteres.";
            $tipo_mensaje = "danger";
        } else {
            try {
                $mcextreccon->setEmailu($emailu);
                $user = $mcextreccon->getByEmail();

                if($user && !empty($user['claveu']) && !empty($user['exp_clave']) && strtotime($user['exp_clave']) >= time() && password_verify($clave_temp, $user['claveu'])){
                    $hash = password_hash($nueva_pass, PASSWORD_DEFAULT);
                    $mcextreccon->setIduser($user['iduser']);
                    $mcextreccon->setPassusu($hash);
                    if($mcextreccon->updPass()){
                        unset($_SESSION['reset_emailu']);
                        $mensaje = "Contraseña actualizada exitosamente.";
                        $tipo_mensaje = "success";
                    } else {
                        $mensaje = "Error al actualizar la contraseña.";
                        $tipo_mensaje = "danger";
                    }
                } else {
                    $mensaje = "La clave temporal es incorrecta, ha expirado o el correo no está registrado.";
                    $tipo_mensaje = "danger";
                }
            } catch (\Throwable $e) {
                $mensaje = "Error al actualizar la contraseña.";
                $tipo_mensaje = "danger";
                error_log('Error de base de datos al restablecer contraseña.');
            }
        }
    }

    include __DIR__ . '/../views/vextreccon.php';
?>
