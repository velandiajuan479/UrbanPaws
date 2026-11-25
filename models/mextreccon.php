<?php
require_once __DIR__ . '/conexion.php';

class mExtreccon {
    // Atributos
    private $iduser;
    private $emailu;
    private $passusu;
    private $claveu;
    private $prinom;
    private $priapel;

    // GETTERS
    function getIduser(){ return $this->iduser; }
    function getEmailu(){ return $this->emailu; }
    function getPassusu(){ return $this->passusu; }
    function getClaveu(){ return $this->claveu; }
    function getPrinom(){ return $this->prinom; }
    function getPriapel(){ return $this->priapel; }

    // SETTERS
    function setIduser($iduser){ $this->iduser = $iduser; }
    function setEmailu($emailu){ $this->emailu = $emailu; }
    function setPassusu($passusu){ $this->passusu = $passusu; }
    function setClaveu($claveu){ $this->claveu = $claveu; }
    function setPrinom($prinom){ $this->prinom = $prinom; }
    function setPriapel($priapel){ $this->priapel = $priapel; }

    // BUSCAR POR EMAIL
    public function getByEmail(){
        $sql = "SELECT iduser, emailu, claveu, exp_clave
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

    // ACTUALIZAR CONTRASEÑA
    public function updPass(){
        $sql = "UPDATE usuario
                SET passusu = :passusu,
                    claveu = :claveu,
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
        $passusu = $this->getPassusu();
        $claveu = null;
        $expClave = null;
        $result->bindParam(":iduser", $iduser, PDO::PARAM_INT);
        $result->bindParam(":passusu", $passusu, PDO::PARAM_STR);
        $result->bindParam(":claveu", $claveu, PDO::PARAM_NULL);
        $result->bindParam(":exp_clave", $expClave, PDO::PARAM_NULL);
        return $result->execute();
    }
}
?>
