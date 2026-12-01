<?php
class mExtolv {
    // Atributos
    private $iduser;
    private $emailu;
    private $claveu;
    private $expClave;

    // GETTERS
    function getIduser(){ return $this->iduser; }
    function getEmailu(){ return $this->emailu; }
    function getClaveu(){ return $this->claveu; }
    function getExpClave(){ return $this->expClave; }

    // SETTERS
    function setIduser($iduser){ $this->iduser = $iduser; }
    function setEmailu($emailu){ $this->emailu = $emailu; }
    function setClaveu($claveu){ $this->claveu = $claveu; }
    function setExpClave($expClave){ $this->expClave = $expClave; }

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
        $sql = "SELECT iduser, prinom, emailu, claveu, exp_clave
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

    // GUARDAR CLAVE TEMPORAL Y EXPIRACIÓN
    public function saveClave(){
        $sql = "UPDATE usuario
                SET claveu = :claveu,
                    exp_clave = :exp_clave
                WHERE iduser = :iduser
                AND estusr = 1";
        $conexion = $this->getPDO();
        $result = $conexion->prepare($sql);
        $iduser = $this->getIduser();
        $claveu = $this->getClaveu();
        $expClave = $this->getExpClave();
        $result->bindParam(":iduser", $iduser, PDO::PARAM_INT);
        $result->bindParam(":claveu", $claveu, PDO::PARAM_STR);
        $result->bindParam(":exp_clave", $expClave, PDO::PARAM_STR);
        return $result->execute();
    }
}
?>
