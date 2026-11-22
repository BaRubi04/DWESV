<?php
    require_once CONFIGDB;
    require_once CONEXION;
    class M_Asignatura extends Conexion{
        
        public function listarAsignaturas() {
            $consulta = "select * from asignaturas";
            $resultado = $this->conexion->query($consulta);
            return $resultado->fetchAll(PDO::FETCH_ASSOC);
        }

        public function anadirAsignatura() {
            $consulta = "select * from profesores where nombre = '".$_POST["profesor"]."'";
            $consulta = "select * from profesores where nombre = :profesor";
            $resultado = $this->conexion->prepare($consulta);
            try{
                $resultado->execute(["profesor" => $_POST["profesor"]]);
                $profesor = $resultado->fetch(PDO::FETCH_ASSOC);
                $consulta = "insert into asignaturas(nombre,color,idProfesor) values (:nombre,:color,:profesor);";
                $resultado->execute(["nombre" => $_POST["nombre"], "color" => $_POST["color"], "profesor" => $profesor["idProfesor"]]);
                return true;
            }catch(PDOEXCEPTION $e){
                return false;
            }
        }

        public function consultaNombreColor() {
            $consulta = "select * from asignaturas where idAsignatura = :id;";
            $resultado = $this->conexion->prepare($consulta);
            $resultado->execute(["id" => $_GET["id"]]); 
            return $resultado->fetch(PDO::FETCH_ASSOC);
        }

        public function modificarAsignatura(){
            $consulta = "update asignaturas set nombre = :nombre, color = :color where idAsignatura = :id;";
            $resultado = $this->conexion->prepare($consulta);
            try{
                $resultado->execute(["nombre" => $_POST["nombre"],"color" => $_POST["color"],"id" => $_POST["idAsignatura"]]);
                return true;
            }catch(PDOEXCEPTION $e){
                return false;
            }
        }

        public function borrarAsignatura(){
            $consulta = "delete from asignaturas where idAsignatura = :id;";
            $resultado = $this->conexion->prepare($consulta);
            try{
                $resultado->execute(["id" => $_GET["id"]]);
                return true;
            }catch(PDOEXCEPTION $e){
                return false;
            }
        }
    }
?>