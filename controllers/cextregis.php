<?php
    require_once(__DIR__ . "/../models/mextregis.php");
    require_once __DIR__ . '/../vendor/autoload.php';
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    use PHPMailer\PHPMailer\SMTP;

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
                        
                        // Enviar correo de bienvenida
                        try {
                            $mail = new PHPMailer(true);
                            $mail->isSMTP();
                            $mail->CharSet = 'UTF-8';
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'preubasbedano@gmail.com';
                            $mail->Password = 'hwhwlbtigtryuwin';
                            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                            $mail->Port = 587;
                            $mail->setFrom('preubasbedano@gmail.com', 'UrbanPaws');
                            $mail->addAddress($emailu);
                            $mail->isHTML(true);
                            $mail->Subject = 'Bienvenido a Urban Paws';
                            
                            $nombre = htmlspecialchars($prinom, ENT_QUOTES, 'UTF-8');
                            $mail->Body = '<p>Hola ' . $nombre . ',</p>'
                                . '<p>Tu cuenta ha sido registrada exitosamente en Urban Paws.</p>'
                                . '<p>Ya puedes iniciar sesión con tus credenciales.</p>';
                            $mail->AltBody = "Hola " . $nombre . ",\n\nTu cuenta ha sido registrada exitosamente en Urban Paws.\nYa puedes iniciar sesión con tus credenciales.";
                            $mail->send();
                            
                            $mensaje .= "<br><small>Se ha enviado un correo de bienvenida a tu correo electrónico.</small>";
                        } catch (\Throwable $e) {
                            error_log('Error sending registration email: ' . $e->getMessage());
                            $mensaje .= "<br><small>No se pudo enviar el correo, pero tu registro fue exitoso.</small>";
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
