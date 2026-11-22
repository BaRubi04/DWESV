<?php
    require_once CONFIGDB;
    require_once CONEXION;
    class M_Horario extends Conexion{
        
        public function listadoAsignaturasCurso(){
            $consulta = "select * from asignaturas inner join `asignaturas-cursos` on asignaturas.idAsignatura = `asignaturas-cursos`.idAsignatura where idCurso = :curso";
            $resultado = $this->conexion->prepare($consulta);
            $resultado->execute(['curso' => $_GET["curso"]]);
            return $resultado->fetchAll(PDO::FETCH_ASSOC);
        }

        public function datosHorario(){
            $consulta = "select dia,hora,nombre,color from asignaturas inner join horario on asignaturas.idAsignatura = horario.idAsignatura where idCurso = :curso";
            $resultado = $this->conexion->prepare($consulta);
            $resultado->execute(['curso' => $_GET["curso"]]);
            return $resultado->fetchAll(PDO::FETCH_ASSOC);
        }

        public function borrarHorario(){
            $consulta = "delete from horario where idCurso = :curso";
            $resultado = $this->conexion->prepare($consulta);
            $resultado->execute(['curso' => $_GET["curso"]]);
        }

        public function modificarHora(){
            $consulta = "update horario set idAsignatura = :asignatura, idProfesor = :profesor where idCurso = :curso and dia = :dia hora = :hora";
            $resultado = $this->conexion->prepare($consulta);
            $resultado->execute(['asignatura' => $_GET["asignatura"]],['profesor' => $_GET["profesor"]],['curso' => $_GET["curso"]],['dia' => $_GET["dia"]],['hora' => $_GET["hora"]]);
        }

        public function anadirDia(){

            $dia;
            switch($_GET["iteradorDias"]){//En la BD, el día es un char de 1, por ende hago lo siguiente:
                case 0:
                    $dia = 'L';
                    break;
                case 1:
                    $dia = 'M';
                    break;
                case 2:
                    $dia = 'X';
                    break;
                case 3:
                    $dia = 'J';
                    break;
                case 4:
                    $dia = 'V';
            }
            
            try {
                $this->conexion->beginTransaction();
                //Antes de hacer el insert, busca el profesor correspondiente a la asignatura
                for($hora = 1; $hora < 8; $hora++){
                    $busquedaProfesor = "SELECT * FROM asignaturas where idAsignatura = :asignaturaHora".$hora;
                    $resultadoFilaAsignatura = $this->conexion->prepare($busquedaProfesor);
                    $resultadoFilaAsignatura->execute(["asignaturaHora".$hora => $_POST["asignaturaHora".$hora]]);
                    $filaAsignatura = $resultadoFilaAsignatura->fetch(PDO::FETCH_ASSOC);

                    $insercion = "INSERT INTO horario (dia, hora, idCurso, idProfesor, idAsignatura) VALUES ('$dia', $hora, :curso, :profesor, :asignaturaHora".$hora.");";
                    $resultadoInsercion = $this->conexion->prepare($insercion);
                    $resultadoInsercion->execute(["curso" => $_GET["curso"], "profesor" => $filaAsignatura["idProfesor"], "asignaturaHora".$hora => $_POST["asignaturaHora".$hora]]);
                }            
                $this->conexion->commit();           
            } catch (Throwable $e) {
                $this->conexion->rollBack();
                throw $e;
            }
        }
    }
?>