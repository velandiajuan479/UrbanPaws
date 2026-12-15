<?php
    require_once(__DIR__ . "/../models/mextregis.php");
    require_once __DIR__ . '/../vendor/autoload.php';
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;
    $smtpUser = "ur6anpaws@gmail.com";
    $smtpPass = "nqiyldbzkwerlpff";

    $prinom   = isset($_POST["prinom"]) ? $_POST["prinom"] : "NULL";
    $seconom  = isset($_POST["seconom"]) ? $_POST["seconom"] : "";
    $priapel  = isset($_POST["priapel"]) ? $_POST["priapel"] : "NULL";
    $segapel  = isset($_POST["segapel"]) ? $_POST["segapel"] : "";
    $docu     = isset($_POST["docu"]) ? $_POST["docu"] : "NULL";
    $teleu    = isset($_POST["teleu"]) ? $_POST["teleu"] : "NULL";
    $emailu   = isset($_POST["emailu"]) ? $_POST["emailu"] : "NULL";
    $passusu  = isset($_POST["passusu"]) ? $_POST["passusu"] : "NULL";
    $ope      = isset($_REQUEST["ope"]) ? $_REQUEST["ope"] : "NULL";

    $mcextregis = new mExtregis();
    $mensaje = "";
    $tipo_mensaje = "";

    if($ope == "register"){
        // Validar que las contraseñas coincidan
        $confirm_pass = isset($_POST["confirm_pass"]) ? $_POST["confirm_pass"] : "";
        
        if($passusu !== $confirm_pass){
            $mensaje = "Las contraseñas no coinciden.";
            $tipo_mensaje = "danger";
        } else {
            // Verificar si el correo ya existe
            $mcextregis->setEmailu($emailu);
            $existe_email = $mcextregis->getByEmail();
            
            if($existe_email){
                $mensaje = "El correo ya está registrado.";
                $tipo_mensaje = "danger";
            } else {
                // Verificar si el teléfono ya existe
                $mcextregis->setTeleu($teleu);
                $existe_tele = $mcextregis->getByTele();
                
                if($existe_tele){
                    $mensaje = "El teléfono ya está registrado.";
                    $tipo_mensaje = "danger";
                } else {
                    // Encriptar contraseña
                    $passHash = password_hash($passusu, PASSWORD_DEFAULT);

                    $mcextregis->setPrinom($prinom);
                    $mcextregis->setSeconom($seconom);
                    $mcextregis->setPriapel($priapel);
                    $mcextregis->setSegapel($segapel);
                    $mcextregis->setDocu($docu);
                    $mcextregis->setTeleu($teleu);
                    $mcextregis->setEmailu($emailu);
                    $mcextregis->setPassusu($passHash);
                    $mcextregis->setEstusr(1); 
                    
                    if($mcextregis->save()){
                        $mensaje = "Registro exitoso. Ahora puedes iniciar sesión.";
                        $tipo_mensaje = "success";
                        
                        // Enviar correo de bienvenida (en segundo plano, sin mensaje en UI)
                        try {
                            $mail = new PHPMailer(true);
                            $mail->isSMTP();
                            $mail->CharSet = 'UTF-8';
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = $smtpUser;
                            $mail->Password = $smtpPass;
                            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                            $mail->Port = 587;
                            $mail->setFrom($smtpUser, 'UrbanPaws');
                            $mail->addAddress($emailu);
                            $mail->isHTML(true);
                            $mail->Subject = 'Bienvenido a Urban Paws';
                            
                            $nombre = htmlspecialchars($prinom, ENT_QUOTES, 'UTF-8');
                            $mail->Body = '<p>Hola ' . $nombre . ',</p>'
                                . '<p>Gracias por confiar en Urban Paws. 🎉</p>'
                                . '<p>Tu cuenta ha sido registrada exitosamente.</p>'
                                . '<p>Ya puedes iniciar sesión y comenzar a explorar.</p>'
                                . '<p>Atentamente,</p>'
                                . '<p>El equipo de Urban Paws</p>';
                            $mail->AltBody = "Hola " . $nombre . ",\n\n"
                                . "Gracias por confiar en Urban Paws. 🎉\n\n"
                                . "Tu cuenta ha sido registrada exitosamente.\n\n"
                                . "Ya puedes iniciar sesión y comenzar a explorar.\n\n"
                                . "Atentamente,\n"
                                . "El equipo de Urban Paws\n";
                            $mail->send();
                        } catch (\Throwable $e) {
                            error_log('Error sending registration email: ' . $e->getMessage());
                        }
                    } else {
                        $mensaje = $mcextregis->getError() ? $mcextregis->getError() : "Error al registrar. Intente nuevamente.";
                        $tipo_mensaje = "danger";
                    }
                }
            }
        }
    }

    require_once("views/vextregis.php");
?>
