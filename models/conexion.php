<?php
class Conexion{
    public function get_conexion(){
        include __DIR__ . '/config.php';
        $dsn = "mysql:host={$host};dbname={$bd};charset=utf8mb4";
        $opciones = array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_SILENT,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        );
        $conexion = new PDO($dsn, $user, $pass, $opciones);
        return $conexion;
    }
}
?>
