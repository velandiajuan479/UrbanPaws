<?php
require_once __DIR__ . '/conexion.php';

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

    // ACTUALIZAR CONTRASEÑA Y LIMPIAR CLAVE TEMPORAL
    public function updPass(){
        $sql = "UPDATE usuario
                SET passusu = :passusu,
                    claveu = NULL,
                    exp_clave = NULL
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
        $result->bindParam(":iduser", $iduser, PDO::PARAM_INT);
        $result->bindParam(":passusu", $passusu, PDO::PARAM_STR);
        return $result->execute();
    }
}
?>
