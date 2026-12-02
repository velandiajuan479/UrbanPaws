<?php

require_once __DIR__ . '/conexion.php';

class mfacrepfac
{
    private $fechaInicio;
    private $fechaFin;
    private $estado;
    private $iduser;
    private $cliente;

    function getFechaInicio()
    {
        return $this->fechaInicio;
    }

    function getFechaFin()
    {
        return $this->fechaFin;
    }

    function getEstado()
    {
        return $this->estado;
    }

    function getIduser()
    {
        return $this->iduser;
    }

    function getCliente()
    {
        return $this->cliente;
    }

    function setFechaInicio($fechaInicio)
    {
        $this->fechaInicio = $fechaInicio;
    }

    function setFechaFin($fechaFin)
    {
        $this->fechaFin = $fechaFin;
    }

    function setEstado($estado)
    {
        $this->estado = $estado;
    }

    function setIduser($iduser)
    {
        $this->iduser = $iduser;
    }

    function setCliente($cliente)
    {
        $this->cliente = $cliente;
    }

    private function aplicarFiltros(&$sql, &$params)
    {
        if ($this->fechaInicio !== null && $this->fechaInicio !== '') {
            $sql .= " AND f.fechfac >= :fechaInicio";
            $params[':fechaInicio'] = $this->fechaInicio;
        }

        if ($this->fechaFin !== null && $this->fechaFin !== '') {
            $sql .= " AND f.fechfac <= :fechaFin";
            $params[':fechaFin'] = $this->fechaFin;
        }

        if ($this->iduser !== null && $this->iduser !== '') {
            $sql .= " AND f.iduser = :iduser";
            $params[':iduser'] = $this->iduser;
        }

        if ($this->cliente !== null && $this->cliente !== '') {
            $sql .= " AND CONCAT(u.prinom, ' ', u.priapel) LIKE :cliente";
            $params[':cliente'] = '%' . $this->cliente . '%';
        }

        if ($this->estado !== null && $this->estado !== '') {
            $estado = strtolower($this->estado);

            if ($estado === 'pagada') {
                $sql .= " AND f.estafac = 1";
            } elseif ($estado === 'pendiente') {
                $sql .= " AND f.estafac = 0 AND f.fechfac >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            } elseif ($estado === 'vencida') {
                $sql .= " AND f.estafac = 0 AND f.fechfac < DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            }
        }
    }

    private function ejecutar($sql, $params, $unico = false)
    {
        $modelo = new Conexion();
        $conexion = $modelo->get_conexion();
        $result = $conexion->prepare($sql);

        foreach ($params as $param => $value) {
            $result->bindValue($param, $value);
        }

        $result->execute();

        return $unico ? $result->fetch(PDO::FETCH_ASSOC) : $result->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getResumen()
    {
        try {
            $sql = "SELECT
                        COUNT(f.idfac) AS total_facturas,
                        COALESCE(SUM(f.preciolin), 0) AS total_facturado,
                        COALESCE(SUM(CASE WHEN f.estafac = 1 THEN f.preciolin ELSE 0 END), 0) AS total_pagado,
                        COALESCE(SUM(CASE WHEN f.estafac = 0 THEN f.preciolin ELSE 0 END), 0) AS total_pendiente,
                        COALESCE(SUM(CASE
                            WHEN f.estafac = 0 AND f.fechfac < DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                            THEN f.preciolin ELSE 0 END), 0) AS total_vencido
                    FROM factura f
                    LEFT JOIN usuario u ON f.iduser = u.iduser
                    WHERE 1 = 1";

            $params = [];
            $this->aplicarFiltros($sql, $params);

            return $this->ejecutar($sql, $params, true);

        } catch (Exception $e) {
            return [
                'total_facturas' => 0,
                'total_facturado' => 0,
                'total_pagado' => 0,
                'total_pendiente' => 0,
                'total_vencido' => 0,
            ];
        }
    }

    public function getPorPeriodo()
    {
        try {
            $sql = "SELECT
                        DATE_FORMAT(f.fechfac, '%Y-%m') AS periodo,
                        COUNT(f.idfac) AS cantidad_facturas,
                        COUNT(CASE WHEN f.estafac = 1 THEN 1 END) AS cant_pagadas,
                        COUNT(CASE WHEN f.estafac = 0 AND f.fechfac >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 END) AS cant_pendientes,
                        COUNT(CASE WHEN f.estafac = 0 AND f.fechfac < DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 END) AS cant_vencidas,
                        COALESCE(SUM(f.preciolin), 0) AS total_facturado,
                        COALESCE(SUM(CASE WHEN f.estafac = 1 THEN f.preciolin ELSE 0 END), 0) AS total_pagado,
                        COALESCE(SUM(CASE WHEN f.estafac = 0 THEN f.preciolin ELSE 0 END), 0) AS total_pendiente
                    FROM factura f
                    LEFT JOIN usuario u ON f.iduser = u.iduser
                    WHERE 1 = 1";

            $params = [];
            $this->aplicarFiltros($sql, $params);

            $sql .= " GROUP BY DATE_FORMAT(f.fechfac, '%Y-%m') ORDER BY periodo ASC";

            return $this->ejecutar($sql, $params);

        } catch (Exception $e) {
            return [];
        }
    }

    public function getPorEstado()
    {
        try {
            $sql = "SELECT
                        CASE
                            WHEN f.estafac = 1 THEN 'Pagada'
                            WHEN f.fechfac < DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 'Vencida'
                            ELSE 'Pendiente'
                        END AS estado,
                        f.preciolin AS subtotal
                    FROM factura f
                    LEFT JOIN usuario u ON f.iduser = u.iduser
                    WHERE 1 = 1";

            $params = [];
            $this->aplicarFiltros($sql, $params);

            $sql = "SELECT estado, COUNT(*) AS cantidad, COALESCE(SUM(subtotal), 0) AS total
                    FROM (" . $sql . ") AS clasificadas
                    GROUP BY estado
                    ORDER BY FIELD(estado, 'Pagada', 'Pendiente', 'Vencida')";

            return $this->ejecutar($sql, $params);

        } catch (Exception $e) {
            return [];
        }
    }

    public function getFacturasReporte()
    {
        try {
            $sql = "SELECT
                        f.idfac,
                        f.fechfac,
                        f.preciolin,
                        f.estafac,
                        f.comenfac,
                        f.iduser,
                        CASE
                            WHEN f.estafac = 1 THEN 'Pagada'
                            WHEN f.fechfac < DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 'Vencida'
                            ELSE 'Pendiente'
                        END AS estado,
                        CONCAT(u.prinom, ' ', u.priapel) AS cliente
                    FROM factura f
                    INNER JOIN usuario u ON f.iduser = u.iduser
                    WHERE 1 = 1";

            $params = [];
            $this->aplicarFiltros($sql, $params);

            $sql .= " ORDER BY f.fechfac DESC, f.idfac DESC";

            return $this->ejecutar($sql, $params);

        } catch (Exception $e) {
            return [];
        }
    }
}

?>
