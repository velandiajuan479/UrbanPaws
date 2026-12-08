<?php
require_once 'conexion.php';

class mUsuVal
{
    // ---------- Perfiles ----------
    private function tienePerfil($iduser, $nomperf){
        try{
            $conexion = (new Conexion())->get_conexion();
            $sql = "SELECT COUNT(*) FROM userxper up
                    INNER JOIN perfil p ON up.idperf = p.idperf
                    WHERE up.iduser = :iduser AND p.nomperf = :nomperf";
            $stmt = $conexion->prepare($sql);
            $stmt->bindValue(':iduser', (int) $iduser, PDO::PARAM_INT);
            $stmt->bindValue(':nomperf', $nomperf);
            $stmt->execute();
            return (int) $stmt->fetchColumn() > 0;
        }catch(PDOException $e){
            error_log("mUsuVal::tienePerfil " . $e->getMessage());
            return false;
        }
    }
    public function esPaseador($iduser){ return $this->tienePerfil($iduser, 'Paseador'); }
    public function esAdmin($iduser){ return $this->tienePerfil($iduser, 'Admin'); }

    // ---------- Certificado de antecedentes ----------

    // Último certificado que subió el paseador (o false si no ha subido ninguno)
    public function getUltimo($iduser){
        try{
            $conexion = (new Conexion())->get_conexion();
            $sql = "SELECT idcert, archivo, nomorig, fecsub, estcert, obsrev, fecrev
                    FROM certificado_antecedentes WHERE iduser = :iduser
                    ORDER BY idcert DESC LIMIT 1";
            $stmt = $conexion->prepare($sql);
            $stmt->bindValue(':iduser', (int) $iduser, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log("mUsuVal::getUltimo " . $e->getMessage());
            return false;
        }
    }

    public function save($iduser, $archivo, $nomorig){
        try{
            $conexion = (new Conexion())->get_conexion();
            $sql = "INSERT INTO certificado_antecedentes (iduser, archivo, nomorig) VALUES (:iduser, :archivo, :nomorig)";
            $stmt = $conexion->prepare($sql);
            $stmt->bindValue(':iduser', (int) $iduser, PDO::PARAM_INT);
            $stmt->bindValue(':archivo', $archivo);
            $stmt->bindValue(':nomorig', $nomorig);
            return $stmt->execute();
        }catch(PDOException $e){
            error_log("mUsuVal::save " . $e->getMessage());
            return false;
        }
    }

    public function getOne($idcert){
        try{
            $conexion = (new Conexion())->get_conexion();
            $stmt = $conexion->prepare("SELECT idcert, iduser, archivo, nomorig, estcert FROM certificado_antecedentes WHERE idcert = :idcert");
            $stmt->bindValue(':idcert', (int) $idcert, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log("mUsuVal::getOne " . $e->getMessage());
            return false;
        }
    }

    // Último certificado de cada paseador, los que están en validación primero
    public function getParaRevisar(){
        try{
            $conexion = (new Conexion())->get_conexion();
            $sql = "SELECT c.idcert, c.iduser, c.nomorig, c.fecsub, c.estcert, c.obsrev, c.fecrev,
                           u.docu, u.prinom, u.seconom, u.priapel, u.emailu, u.teleu
                    FROM certificado_antecedentes c
                    INNER JOIN usuario u ON u.iduser = c.iduser
                    WHERE c.idcert = (SELECT MAX(c2.idcert) FROM certificado_antecedentes c2 WHERE c2.iduser = c.iduser)
                    ORDER BY (c.estcert = 'en_validacion') DESC, c.fecsub DESC";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log("mUsuVal::getParaRevisar " . $e->getMessage());
            return [];
        }
    }

    // Solo cambia certificados que sigan en validación. true únicamente si se modificó una fila.
    public function revisar($idcert, $estcert, $obsrev, $idrev){
        try{
            $conexion = (new Conexion())->get_conexion();
            $sql = "UPDATE certificado_antecedentes
                    SET estcert = :estcert, obsrev = :obsrev, idrev = :idrev, fecrev = NOW()
                    WHERE idcert = :idcert AND estcert = 'en_validacion'";
            $stmt = $conexion->prepare($sql);
            $stmt->bindValue(':estcert', $estcert);
            $stmt->bindValue(':obsrev', $obsrev);
            $stmt->bindValue(':idrev', (int) $idrev, PDO::PARAM_INT);
            $stmt->bindValue(':idcert', (int) $idcert, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        }catch(PDOException $e){
            error_log("mUsuVal::revisar " . $e->getMessage());
            return false;
        }
    }

    // ---------- Validación anterior (se mantiene hasta el paso 4) ----------

    public function getPendientes(){
        try{
            $conexion = (new Conexion())->get_conexion();
            $sql = "SELECT u.iduser, u.docu, u.prinom, u.seconom, u.priapel, u.emailu, u.teleu, u.estusr,
                           GROUP_CONCAT(DISTINCT a.tipante SEPARATOR ', ') AS antecedentes
                    FROM usuario u
                    INNER JOIN userxper up ON u.iduser = up.iduser
                    INNER JOIN perfil p ON up.idperf = p.idperf
                    LEFT JOIN userxante ua ON u.iduser = ua.iduser
                    LEFT JOIN antecedente a ON ua.idante = a.idante
                    WHERE p.nomperf = 'Paseador' AND u.estusr = 0
                    GROUP BY u.iduser
                    ORDER BY u.prinom ASC";
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log("mUsuVal::getPendientes " . $e->getMessage());
            return [];
        }
    }

    public function validar($iduser, $estusr){
        try{
            $conexion = (new Conexion())->get_conexion();
            $sql = "UPDATE usuario SET estusr = :estusr
                    WHERE iduser = :iduser AND estusr = 0
                      AND iduser IN (SELECT up.iduser FROM userxper up
                                     INNER JOIN perfil p ON up.idperf = p.idperf
                                     WHERE p.nomperf = 'Paseador')";
            $stmt = $conexion->prepare($sql);
            $stmt->bindValue(':estusr', (int) $estusr, PDO::PARAM_INT);
            $stmt->bindValue(':iduser', (int) $iduser, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        }catch(PDOException $e){
            error_log("mUsuVal::validar " . $e->getMessage());
            return false;
        }
    }
}
?>