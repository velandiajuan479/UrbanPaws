<?php

require_once __DIR__ . '/conexion.php';

class mfacfac
{
    private $idfac;
    private $fechfac;
    private $preciolin;
    private $estafac;
    private $comenfac;
    private $iduser;
    private $iddetfac;

    function getIdfac()
    {
        return $this->idfac;
    }

    function getFechfac()
    {
        return $this->fechfac;
    }

    function getPreciolin()
    {
        return $this->preciolin;
    }

    function getEstafac()
    {
        return $this->estafac;
    }

    function getComenfac()
    {
        return $this->comenfac;
    }

    function getIduser()
    {
        return $this->iduser;
    }

    function getIddetfac()
    {
        return $this->iddetfac;
    }

    function setIdfac($idfac)
    {
        $this->idfac = $idfac;
    }

    function setFechfac($fechfac)
    {
        $this->fechfac = $fechfac;
    }

    function setPreciolin($preciolin)
    {
        $this->preciolin = $preciolin;
    }

    function setEstafac($estafac)
    {
        $this->estafac = $estafac;
    }

    function setComenfac($comenfac)
    {
        $this->comenfac = $comenfac;
    }

    function setIduser($iduser)
    {
        $this->iduser = $iduser;
    }

    function setIddetfac($iddetfac)
    {
        $this->iddetfac = $iddetfac;
    }

    public function getAll()
    {
        try {
            $sql = "SELECT
                        f.idfac,
                        f.fechfac,
                        f.preciolin,
                        f.estafac,
                        f.comenfac,
                        f.iduser,
                        f.iddetfac,
                        u.docu,
                        CONCAT(u.prinom, ' ', u.priapel) AS cliente,
                        CASE
                            WHEN f.estafac = 1 THEN 'Pagada'
                            WHEN f.fechfac < DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 'Vencida'
                            ELSE 'Pendiente'
                        END AS estado,
                        r.nomrut AS ruta,
                        m.nommasc AS mascota,
                        p.idpas,
                        p.servtipo
                    FROM factura f
                    INNER JOIN usuario u ON f.iduser = u.iduser
                    LEFT JOIN detallefac d ON f.iddetfac = d.iddetfac
                    LEFT JOIN ruta r ON d.idrut = r.idrut
                    LEFT JOIN mascotas m ON d.idmasc = m.idmasc
                    LEFT JOIN servicio s ON d.idserv = s.idserv
                    LEFT JOIN paseo p ON s.idpas = p.idpas
                    ORDER BY f.idfac DESC";

            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $result->execute();

            return $result->fetchAll(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            return [];
        }
    }

    public function getOne()
    {
        try {
            $sql = "SELECT
                        f.idfac,
                        f.fechfac,
                        f.preciolin,
                        f.estafac,
                        f.comenfac,
                        f.iduser,
                        f.iddetfac,
                        u.docu,
                        CONCAT(u.prinom, ' ', u.priapel) AS cliente,
                        CASE
                            WHEN f.estafac = 1 THEN 'Pagada'
                            WHEN f.fechfac < DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 'Vencida'
                            ELSE 'Pendiente'
                        END AS estado,
                        r.nomrut AS ruta,
                        m.nommasc AS mascota,
                        p.idpas,
                        p.servtipo
                    FROM factura f
                    INNER JOIN usuario u ON f.iduser = u.iduser
                    LEFT JOIN detallefac d ON f.iddetfac = d.iddetfac
                    LEFT JOIN ruta r ON d.idrut = r.idrut
                    LEFT JOIN mascotas m ON d.idmasc = m.idmasc
                    LEFT JOIN servicio s ON d.idserv = s.idserv
                    LEFT JOIN paseo p ON s.idpas = p.idpas
                    WHERE f.idfac = :idfac";

            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $result->bindParam(':idfac', $this->idfac, PDO::PARAM_INT);
            $result->execute();

            return $result->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            return false;
        }
    }

    public function getByPaseo($idpas)
    {
        try {
            $sql = "SELECT f.idfac, f.fechfac, f.preciolin, f.estafac
                    FROM factura f
                    INNER JOIN detallefac d ON f.iddetfac = d.iddetfac
                    INNER JOIN servicio s ON d.idserv = s.idserv
                    WHERE s.idpas = :idpas
                    LIMIT 1";

            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $result->bindParam(':idpas', $idpas, PDO::PARAM_INT);
            $result->execute();

            return $result->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            return false;
        }
    }

    public function generarDesdePaseo($idpas)
    {
        $conexion = null;

        try {
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $conexion->beginTransaction();

            $sql = "SELECT
                        p.idpas, p.estapas, p.idmasc, p.idrut, p.iduser, p.descserv, p.servtipo,
                        r.nomrut, r.precioini, r.horaini, r.horafin,
                        TIMEDIFF(r.horafin, r.horaini) AS timpfin,
                        m.nommasc
                    FROM paseo p
                    LEFT JOIN ruta r ON p.idrut = r.idrut
                    LEFT JOIN mascotas m ON p.idmasc = m.idmasc
                    WHERE p.idpas = :idpas
                    FOR UPDATE";

            $result = $conexion->prepare($sql);
            $result->bindParam(':idpas', $idpas, PDO::PARAM_INT);
            $result->execute();
            $paseo = $result->fetch(PDO::FETCH_ASSOC);

            if (!$paseo) {
                $conexion->rollBack();
                return ['error' => 'No existe el paseo solicitado.'];
            }

            if (strtolower((string) $paseo['estapas']) !== 'aceptado') {
                $conexion->rollBack();
                return ['error' => 'El paseo debe estar aceptado para generar su factura.'];
            }

            $result = $conexion->prepare("SELECT f.idfac
                                          FROM factura f
                                          INNER JOIN detallefac d ON f.iddetfac = d.iddetfac
                                          INNER JOIN servicio s ON d.idserv = s.idserv
                                          WHERE s.idpas = :idpas
                                          LIMIT 1");
            $result->bindParam(':idpas', $idpas, PDO::PARAM_INT);
            $result->execute();
            $existente = $result->fetch(PDO::FETCH_ASSOC);

            if ($existente) {
                $conexion->rollBack();
                return ['idfac' => (int) $existente['idfac'], 'reutilizada' => true];
            }

            $subtotal = round((float) ($paseo['precioini'] ?? 0), 2);
            $timpfin = !empty($paseo['timpfin']) ? $paseo['timpfin'] : null;
            $comenfac = $paseo['descserv'] !== null && $paseo['descserv'] !== ''
                ? $paseo['descserv']
                : 'Paseo ' . ($paseo['servtipo'] ?: 'programado') . ' por ' . ($paseo['nomrut'] ?: 'ruta asignada');

            $result = $conexion->prepare("INSERT INTO servicio (idpas, idrut, iduser)
                                          VALUES (:idpas, :idrut, :iduser)");
            $result->bindParam(':idpas', $paseo['idpas'], PDO::PARAM_INT);
            $result->bindParam(':idrut', $paseo['idrut'], PDO::PARAM_INT);
            $result->bindParam(':iduser', $paseo['iduser'], PDO::PARAM_INT);
            $result->execute();
            $idserv = (int) $conexion->lastInsertId();

            $result = $conexion->prepare("INSERT INTO detallefac
                                          (timpfin, subtotal, idrut, idserv, idmasc)
                                          VALUES (:timpfin, :subtotal, :idrut, :idserv, :idmasc)");
            $result->bindParam(':timpfin', $timpfin, PDO::PARAM_STR);
            $result->bindParam(':subtotal', $subtotal);
            $result->bindParam(':idrut', $paseo['idrut'], PDO::PARAM_INT);
            $result->bindParam(':idserv', $idserv, PDO::PARAM_INT);
            $result->bindParam(':idmasc', $paseo['idmasc'], PDO::PARAM_INT);
            $result->execute();
            $iddetfac = (int) $conexion->lastInsertId();

            $result = $conexion->prepare("INSERT INTO factura
                                          (fechfac, preciolin, estafac, comenfac, iduser, iddetfac)
                                          VALUES (CURDATE(), :preciolin, 0, :comenfac, :iduser, :iddetfac)");
            $result->bindParam(':preciolin', $subtotal);
            $result->bindParam(':comenfac', $comenfac, PDO::PARAM_STR);
            $result->bindParam(':iduser', $paseo['iduser'], PDO::PARAM_INT);
            $result->bindParam(':iddetfac', $iddetfac, PDO::PARAM_INT);
            $result->execute();
            $idfac = (int) $conexion->lastInsertId();

            $result = $conexion->prepare("UPDATE paseo SET estapas = 'Finalizado' WHERE idpas = :idpas");
            $result->bindParam(':idpas', $idpas, PDO::PARAM_INT);
            $result->execute();

            $conexion->commit();

            return ['idfac' => $idfac, 'idpas' => (int) $idpas];

        } catch (Exception $e) {
            if ($conexion && $conexion->inTransaction()) {
                $conexion->rollBack();
            }
            return ['error' => 'No se pudo generar la factura. Inténtalo de nuevo.'];
        }
    }

    public function marcarPagada($idfac)
    {
        try {
            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare("UPDATE factura SET estafac = 1 WHERE idfac = :idfac");
            $result->bindParam(':idfac', $idfac, PDO::PARAM_INT);
            return $result->execute();

        } catch (Exception $e) {
            return false;
        }
    }

    public function save()
    {
        try {
            $sql = "INSERT INTO factura
                    (fechfac, preciolin, estafac, comenfac, iduser, iddetfac)
                    VALUES
                    (:fechfac, :preciolin, :estafac, :comenfac, :iduser, :iddetfac)";

            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);

            $result->bindParam(':fechfac', $this->fechfac, PDO::PARAM_STR);
            $result->bindParam(':preciolin', $this->preciolin, PDO::PARAM_STR);
            $result->bindParam(':estafac', $this->estafac, PDO::PARAM_INT);
            $result->bindParam(':comenfac', $this->comenfac, PDO::PARAM_STR);
            $result->bindParam(':iduser', $this->iduser, PDO::PARAM_INT);
            $result->bindParam(':iddetfac', $this->iddetfac, PDO::PARAM_INT);
            $result->execute();

        } catch (Exception $e) {
        }
    }

    public function upd()
    {
        try {
            $sql = "UPDATE factura
                    SET fechfac = :fechfac,
                        preciolin = :preciolin,
                        estafac = :estafac,
                        comenfac = :comenfac,
                        iduser = :iduser,
                        iddetfac = :iddetfac
                    WHERE idfac = :idfac";

            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);

            $result->bindParam(':idfac', $this->idfac, PDO::PARAM_INT);
            $result->bindParam(':fechfac', $this->fechfac, PDO::PARAM_STR);
            $result->bindParam(':preciolin', $this->preciolin, PDO::PARAM_STR);
            $result->bindParam(':estafac', $this->estafac, PDO::PARAM_INT);
            $result->bindParam(':comenfac', $this->comenfac, PDO::PARAM_STR);
            $result->bindParam(':iduser', $this->iduser, PDO::PARAM_INT);
            $result->bindParam(':iddetfac', $this->iddetfac, PDO::PARAM_INT);
            $result->execute();

        } catch (Exception $e) {
        }
    }

    public function del()
    {
        try {
            $sql = "DELETE FROM factura WHERE idfac = :idfac";

            $modelo = new Conexion();
            $conexion = $modelo->get_conexion();
            $result = $conexion->prepare($sql);
            $result->bindParam(':idfac', $this->idfac, PDO::PARAM_INT);
            $result->execute();

        } catch (Exception $e) {
        }
    }
}

?>
