<?php
    require_once CONFIGDB;
    require_once CONEXION;
    class M_Profesor extends Conexion{

        public function listarProfesores() {
            $consulta = "select * from profesores";
            $resultado = $this->conexion->query($consulta);
            return $resultado->fetchAll(PDO::FETCH_ASSOC);
        }

        public function anadirProfesor() {
            $consulta = "insert into profesores(nombre,nombreApellidos,siglas,correo,etapa_principal,tutor) values (:nombre,:nombreApellidos,:siglas,:correo,:etapa_principal,:tutor);";
            $resultado = $this->conexion->prepare($consulta);
            try{
                $resultado->execute([
                    "nombre" => $_POST["nombre"], 
                    "nombreApellidos" => $_POST["nombreApellidos"], 
                    "siglas" => $_POST["siglas"],
                    "correo" => $_POST["correo"],
                    "etapa_principal" => $_POST["etapa_principal"],
                    "tutor" => $_POST["tutor"]
                ]);
            }catch(PDOEXCEPTION $e){
                if($e->errorInfo[1] == 1406)
                    return 'Uno de los campos tenía datos de más';
                return 'fallo al añadir profesor';
            }
        }

        /* meter funcion para sacar datos para modificar */

        public function modificarProfesor(){
            if(isset($_POST["tutor"]))
                $tutor = 1;
            else 
                $tutor = 0;
            $consulta = "update profesores set nombre = :nombre, nombreApellidos = :nombreApellidos, siglas = :siglas, correo = :correo, etapa_principal = :etapa_principal, tutor = :tutor where idProfesor = :idProfesor;";
            $resultado = $this->conexion->prepare($consulta);
            try{
                $resultado->execute([
                    "idProfesor" => $_POST["idProfesor"],
                    "nombre" => $_POST["nombre"], 
                    "nombreApellidos" => $_POST["nombreApellidos"], 
                    "siglas" => $_POST["siglas"],
                    "correo" => $_POST["correo"],
                    "etapa_principal" => $_POST["etapa_principal"],
                    "tutor" => $tutor
                ]);
            }catch(PDOEXCEPTION $e){
                return 'Fallo al modificar profesor';
            }
        }

        public function borrarProfesor(){
            $consulta = "delete from profesores where idProfesor = :idProfesor;";
            $resultado = $this->conexion->prepare($consulta);
            try{
                $resultado->execute(["idProfesor" => $_GET["id"]]);
            }catch(PDOEXCEPTION $e){
                return 'Fallo al borrar profesor';
            }
        }

        public function asignarProfesor(){
            $consulta = "insert into `asignacion-profesores` values(:idProfesor,:idAsignatura,:idCurso);";
            $resultado = $this->conexion->prepare($consulta);
            try{
                $resultado->execute(["idProfesor" => $_POST["idProfesor"],"idAsignatura" => $_POST["asignatura"],"idCurso" => $_POST["curso"]]);
            }catch(PDOEXCEPTION $e){
                if($e->errorInfo[1] == 1062)
                    return 'Error 1062';
                return 'Fallo al asignarProfesor';
            }
        }
    }
?>