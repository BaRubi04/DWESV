<?php
    require_once CONFIGDB;
    class Conexion{
        protected $conexion;
        function __construct(){
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            $this->conexion = new PDO(SERVBD,USUARIO,CONTRASEÑA,$opciones);
        }
    }
?>