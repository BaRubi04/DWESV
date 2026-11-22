<?php
    require_once CONFIGDB;
    require_once CONEXION;
    class M_Usuario extends Conexion{
        public function iniciarSesion(){
            $consulta = "select * from usuarios where nombre = :nombre and cont = :cont;";
            $resultado = $this->conexion->prepare($consulta);
            $resultado->execute(['nombre' => $_POST["nombre"], 'cont' => $_POST["pw"]]);
            if($fila = $resultado->fetch(PDO::FETCH_ASSOC)){
                session_start();
                $_SESSION["usuario"] = $fila["nombre"];
            }
        }
    }
?>