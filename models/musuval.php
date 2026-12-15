<?php
require_once 'conexion.php';

class mUsuVal
{
    // Paseadores pendientes de validar (estusr = 0)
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

    // estusr: 1 = aprobado, 2 = rechazado. Solo cambia paseadores que sigan pendientes.
    // Devuelve true únicamente si se modificó una fila.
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
    
    // ---------- Solicitudes "Quiero ser paseador" (tabla certificado_antecedentes) ----------

    // Última solicitud del usuario (o null).
    public function getSolicitudUsuario($iduser){
        try{
            $c = (new Conexion())->get_conexion();
            $st = $c->prepare("SELECT idcert, nomorig, fecsub, estcert, obsrev FROM certificado_antecedentes
                               WHERE iduser = :u ORDER BY idcert DESC LIMIT 1");
            $st->bindValue(':u', (int) $iduser, PDO::PARAM_INT);
            $st->execute();
            $r = $st->fetch(PDO::FETCH_ASSOC);
            return $r ?: null;
        }catch(PDOException $e){
            error_log("mUsuVal::getSolicitudUsuario " . $e->getMessage());
            return null;
        }
    }

    public function esPaseador($iduser){
        try{
            $c = (new Conexion())->get_conexion();
            $st = $c->prepare("SELECT 1 FROM userxper up INNER JOIN perfil p ON p.idperf = up.idperf
                               WHERE up.iduser = :u AND p.nomperf = 'Paseador' LIMIT 1");
            $st->bindValue(':u', (int) $iduser, PDO::PARAM_INT);
            $st->execute();
            return (bool) $st->fetchColumn();
        }catch(PDOException $e){
            error_log("mUsuVal::esPaseador " . $e->getMessage());
            return false;
        }
    }

    public function crearSolicitud($iduser, $ruta, $nomorig){
        try{
            $c = (new Conexion())->get_conexion();
            $st = $c->prepare("INSERT INTO certificado_antecedentes (iduser, archivo, nomorig, estcert)
                               VALUES (:u, :a, :n, 'en_validacion')");
            $st->bindValue(':u', (int) $iduser, PDO::PARAM_INT);
            $st->bindValue(':a', $ruta);
            $st->bindValue(':n', mb_substr($nomorig, 0, 150));
            return $st->execute();
        }catch(PDOException $e){
            error_log("mUsuVal::crearSolicitud " . $e->getMessage());
            return false;
        }
    }

    // Solicitudes en validación, con los datos del solicitante.
    public function getSolicitudes(){
        try{
            $c = (new Conexion())->get_conexion();
            $st = $c->prepare("SELECT ca.idcert, ca.fecsub, ca.nomorig, u.iduser, u.docu, u.prinom, u.seconom,
                                      u.priapel, u.emailu, u.teleu
                               FROM certificado_antecedentes ca
                               INNER JOIN usuario u ON u.iduser = ca.iduser
                               WHERE ca.estcert = 'en_validacion'
                               ORDER BY ca.fecsub ASC");
            $st->execute();
            return $st->fetchAll(PDO::FETCH_ASSOC);
        }catch(PDOException $e){
            error_log("mUsuVal::getSolicitudes " . $e->getMessage());
            return [];
        }
    }

    public function getCertificado($idcert){
        try{
            $c = (new Conexion())->get_conexion();
            $st = $c->prepare("SELECT archivo, nomorig FROM certificado_antecedentes WHERE idcert = :i");
            $st->bindValue(':i', (int) $idcert, PDO::PARAM_INT);
            $st->execute();
            return $st->fetch(PDO::FETCH_ASSOC) ?: null;
        }catch(PDOException $e){
            error_log("mUsuVal::getCertificado " . $e->getMessage());
            return null;
        }
    }

    // Aprueba o rechaza una solicitud pendiente. Al aprobar agrega el perfil Paseador (conserva el de Cliente).
    public function resolverSolicitud($idcert, $aprobar, $idrev, $obs = null){
        $c = null;
        try{
            $c = (new Conexion())->get_conexion();
            $c->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $c->beginTransaction();
            $st = $c->prepare("UPDATE certificado_antecedentes
                               SET estcert = :e, idrev = :r, fecrev = NOW(), obsrev = :o
                               WHERE idcert = :i AND estcert = 'en_validacion'");
            $st->bindValue(':e', $aprobar ? 'aprobado' : 'rechazado');
            $st->bindValue(':r', (int) $idrev, PDO::PARAM_INT);
            $st->bindValue(':o', $obs !== null && $obs !== '' ? mb_substr($obs, 0, 255) : null);
            $st->bindValue(':i', (int) $idcert, PDO::PARAM_INT);
            $st->execute();
            if ($st->rowCount() < 1) { $c->rollBack(); return false; }
            if ($aprobar) {
                $c->prepare("INSERT IGNORE INTO userxper (iduser, idperf)
                             SELECT ca.iduser, p.idperf FROM certificado_antecedentes ca
                             INNER JOIN perfil p ON p.nomperf = 'Paseador'
                             WHERE ca.idcert = :i")->execute([':i' => (int) $idcert]);
            }
            $c->commit();
            return true;
        }catch(Exception $e){
            if ($c && $c->inTransaction()) { $c->rollBack(); }
            error_log("mUsuVal::resolverSolicitud " . $e->getMessage());
            return false;
        }
    }
}
?>
