<?php
require_once __DIR__ . '/conexion.php';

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

    // BUSCAR POR EMAIL
    public function getByEmail(){
        $sql = "SELECT iduser, prinom, emailu, claveu, exp_clave
                FROM usuario
                WHERE emailu = :emailu
                AND estusr = 1
                LIMIT 1";
        $modelo = new Conexion();
        $conexion = $modelo->get_conexion();
        $result = $conexion->prepare($sql);
        if(!$result){
            return false;
        }
        $emailu = $this->getEmailu();
        $result->bindParam(":emailu", $emailu, PDO::PARAM_STR);
        $result->execute();
        return $result->fetch(PDO::FETCH_ASSOC);
    }

    // GUARDAR CLAVE TEMPORAL
    public function saveClave(){
        $sql = "UPDATE usuario
                SET claveu = :claveu,
                    exp_clave = :exp_clave
                WHERE iduser = :iduser
                AND estusr = 1";
        $modelo = new Conexion();
        $conexion = $modelo->get_conexion();
        $result = $conexion->prepare($sql);
        if(!$result){
            return false;
        }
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
