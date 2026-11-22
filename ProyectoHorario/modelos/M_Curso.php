<?php
    require_once CONFIGDB;
    require_once CONEXION;
    class M_Curso extends Conexion{
         
        public function listadoCursosSinHorario(){
            $consulta = "select * from cursos c where not exists (select * from horario h where h.idCurso = c.idCurso);";
            $resultado = $this->conexion->query($consulta); //Usamos Query por que no hay parámetros (es prepare + execute)
            return $resultado->fetchAll(PDO::FETCH_ASSOC);
        }

        public function listadoCursosConHorario(){
            $consulta = "select DISTINCT c.idCurso, c.nombre from cursos as c inner join horario as h on c.idCurso = h.idCurso;";
            $resultado = $this->conexion->query($consulta);
            return $resultado->fetchAll(PDO::FETCH_ASSOC);
        }

        public function nombreCurso(){
            $consulta = "select * from cursos where idCurso = :curso;";
            $resultado = $this->conexion->prepare($consulta);
            $resultado->execute(["curso" => $_GET["curso"]]);
            return $resultado->fetch(PDO::FETCH_ASSOC);
        }

    }
?>