<?php
class Empleado{
    private $conn;
    private $table_name "empleado";
    
    public $cod_empleado;
    public $nombres;
    public $apellidos; #joleydi
    public $dni;

    public function _construct($db){
        $this->conn = $db;
    }
}
