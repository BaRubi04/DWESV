<?php
    require_once CONFIGDB;
    class Conexion{
        protected $conexion;
        function __construct(){
            $this->conexion = new PDO(SERVBD,USUARIO,CONTRASEÑA);
        }
    }
?>