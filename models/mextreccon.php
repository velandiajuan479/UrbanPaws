<?php
class mExtreccon {
    // Atributos
    private $iduser;
    private $emailu;
    private $passusu;

    // GETTERS
    function getIduser(){ return $this->iduser; }
    function getEmailu(){ return $this->emailu; }
    function getPassusu(){ return $this->passusu; }

    // SETTERS
    function setIduser($iduser){ $this->iduser = $iduser; }
    function setEmailu($emailu){ $this->emailu = $emailu; }
    function setPassusu($passusu){ $this->passusu = $passusu; }

    // CONEXIÓN LOCAL (XAMPP / MySQL)
    private function getPDO(){
        $dsn = "mysql:host=localhost;dbname=UrbanPaws;charset=utf8mb4";
        return new PDO($dsn, "root", "", array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ));
    }

    // BUSCAR POR EMAIL (usuario activo)
    public function getByEmail(){
        $sql = "SELECT iduser, emailu, passusu, claveu, exp_clave
                FROM usuario
                WHERE emailu = :emailu
                AND estusr = 1
                LIMIT 1";
        $conexion = $this->getPDO();
        $result = $conexion->prepare($sql);
        $emailu = $this->getEmailu();
        $result->bindParam(":emailu", $emailu, PDO::PARAM_STR);
        $result->execute();
        return $result->fetch(PDO::FETCH_ASSOC);
    }

    // ACTUALIZAR CONTRASEÑA Y LIMPIAR CLAVE TEMPORAL
    public function updPass(){
        $sql = "UPDATE usuario
                SET passusu = :passusu,
                    claveu = NULL,
                    exp_clave = NULL
                WHERE iduser = :iduser
                AND estusr = 1";
        $conexion = $this->getPDO();
        $result = $conexion->prepare($sql);
        $iduser = $this->getIduser();
        $passusu = $this->getPassusu();
        $result->bindParam(":iduser", $iduser, PDO::PARAM_INT);
        $result->bindParam(":passusu", $passusu, PDO::PARAM_STR);
        return $result->execute();
    }
}
?>
