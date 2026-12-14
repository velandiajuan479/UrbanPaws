<?php
class mCofpag
{
    private $idpag;
    private $nompag;
    private $titpag;
    private $mostpag;
    private $icopag;
    private $rutpag;
    private $ordpag;
    private $descpag;
    private $idmod;

    // Getters
    function getIdpag()  { return $this->idpag; }
    function getNompag() { return $this->nompag; }
    function getTitpag() { return $this->titpag; }
    function getMostpag(){ return $this->mostpag; }
    function getIcopag() { return $this->icopag; }
    function getRutpag() { return $this->rutpag; }
    function getOrdpag() { return $this->ordpag; }
    function getDescpag(){ return $this->descpag; }
    function getIdmod()  { return $this->idmod; }

    // Setters
    function setIdpag($v)  { return $this->idpag  = $v; }
    function setNompag($v) { return $this->nompag = $v; }
    function setTitpag($v) { return $this->titpag = $v; }
    function setMostpag($v){ return $this->mostpag= $v; }
    function setIcopag($v) { return $this->icopag = $v; }
    function setRutpag($v) { return $this->rutpag = $v; }
    function setOrdpag($v) { return $this->ordpag = $v; }
    function setDescpag($v){ return $this->descpag= $v; }
    function setIdmod($v)  { return $this->idmod  = $v; }

    public function getModulos(){
        try{
            $sql = "SELECT idmod, nommod, estamod FROM modulo ORDER BY ordmod ASC, nommod ASC";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $result->execute();
            return $result->fetchAll(PDO::FETCH_ASSOC);
        }catch(Exception $e){ echo "Error 7: " . $e; }
    }

    public function getAll(){
        try{
            $sql = "SELECT p.idpag, p.nompag, p.titpag, p.mostpag, p.icopag, p.rutpag, p.ordpag, p.descpag,
                           p.idmod, m.nommod, v.codval AS estado
                    FROM pagina p
                    LEFT JOIN modulo m ON p.idmod = m.idmod
                    LEFT JOIN valor v ON p.mostpag = v.idval AND v.iddom = 1
                    ORDER BY p.ordpag ASC";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $result->execute();
            return $result->fetchAll(PDO::FETCH_ASSOC);
        }catch(Exception $e){ echo "Error 1: " . $e; }
    }

    public function getOne(){
        try{
            $sql = "SELECT p.idpag, p.nompag, p.titpag, p.mostpag, p.icopag, p.rutpag, p.ordpag, p.descpag,
                           p.idmod, v.codval AS estado
                    FROM pagina p
                    LEFT JOIN valor v ON p.mostpag = v.idval AND v.iddom = 1
                    WHERE p.idpag = :idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $result->bindParam(":idpag", $idpag);
            $result->execute();
            return $result->fetch(PDO::FETCH_ASSOC);
        }catch(Exception $e){ echo "Error 2: " . $e; }
    }

    public function save(){
        try{
            $sql = "INSERT INTO pagina(nompag, titpag, mostpag, icopag, rutpag, ordpag, descpag, idmod)
                    VALUES(:nompag, :titpag, :mostpag, :icopag, :rutpag, :ordpag, :descpag, :idmod)";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $nompag  = $this->getNompag();  $result->bindParam(":nompag",  $nompag);
            $titpag  = $this->getTitpag();  $result->bindParam(":titpag",  $titpag);
            $mostpag = $this->getMostpag(); $result->bindParam(":mostpag", $mostpag);
            $icopag  = $this->getIcopag();  $result->bindParam(":icopag",  $icopag);
            $rutpag  = $this->getRutpag();  $result->bindParam(":rutpag",  $rutpag);
            $ordpag  = $this->getOrdpag();  $result->bindParam(":ordpag",  $ordpag);
            $descpag = $this->getDescpag(); $result->bindParam(":descpag", $descpag);
            $idmod   = $this->getIdmod();   $result->bindParam(":idmod",   $idmod);
            $result->execute();
        }catch(Exception $e){ echo "Error 3: " . $e; }
    }

    public function upd(){
        try{
            $sql = "UPDATE pagina SET
                    nompag=:nompag, titpag=:titpag, mostpag=:mostpag,
                    icopag=:icopag, rutpag=:rutpag, ordpag=:ordpag, descpag=:descpag, idmod=:idmod
                    WHERE idpag=:idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $nompag  = $this->getNompag();  $result->bindParam(":nompag",  $nompag);
            $titpag  = $this->getTitpag();  $result->bindParam(":titpag",  $titpag);
            $mostpag = $this->getMostpag(); $result->bindParam(":mostpag", $mostpag);
            $icopag  = $this->getIcopag();  $result->bindParam(":icopag",  $icopag);
            $rutpag  = $this->getRutpag();  $result->bindParam(":rutpag",  $rutpag);
            $ordpag  = $this->getOrdpag();  $result->bindParam(":ordpag",  $ordpag);
            $descpag = $this->getDescpag(); $result->bindParam(":descpag", $descpag);
            $idmod   = $this->getIdmod();   $result->bindParam(":idmod",   $idmod);
            $idpag   = $this->getIdpag();   $result->bindParam(":idpag",   $idpag);
            $result->execute();
        }catch(Exception $e){ echo "Error 4: " . $e; }
    }

    public function toggleMostpag(){
        try{
            $sql = "UPDATE pagina SET mostpag=CASE WHEN mostpag='1' THEN '2' ELSE '1' END WHERE idpag=:idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $result->bindParam(":idpag", $idpag);
            $result->execute();
        }catch(Exception $e){ echo "Error 6: " . $e; }
    }

    public function del(){
        try{
            $sql = "DELETE FROM pagina WHERE idpag=:idpag";
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $idpag = $this->getIdpag();
            $result->bindParam(":idpag", $idpag);
            $result->execute();
        }catch(Exception $e){ echo "Error 5: " . $e; }
    }
}
?>
