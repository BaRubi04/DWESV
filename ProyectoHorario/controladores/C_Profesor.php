<?php
    require_once MODELO_PROFESOR;
    require_once MODELO_ASIGNATURA;
    require_once MODELO_CURSO;
    class C_Profesor{
        
        public $vista,$mensaje;
        private $modeloProfesor,$modeloCurso,$modeloAsignatura;
        function __construct(){
            $this->modeloProfesor = new M_Profesor();
            $this->modeloCurso = new M_Curso();
            $this->modeloAsignatura = new M_Asignatura();
        }

        public function listarProfesores() {
            session_start();
            $this->mensaje = $_SESSION['mensaje'] ?? '';
            unset($_SESSION['mensaje']);
            $this->vista = VISTA_LISTADO_PROFESORES;
            return $this->modeloProfesor->listarProfesores();
        }

        public function formularioAlta(){
            session_start();
            $this->mensaje = $_SESSION['mensaje'] ?? '';
            unset($_SESSION['mensaje']);
            $this->vista = VISTA_FORMULARIO_ALTA_PROFESORES;
        }
        public function anadirProfesor() {
            session_start();
            $_SESSION['mensaje'] = $this->modeloProfesor->anadirProfesor();
            header('Location: '.PROCESO_LISTADO_PROFESORES);
        }
        
        public function formularioModificar(){
            session_start();
            $this->mensaje = $_SESSION['mensaje'] ?? '';
            unset($_SESSION['mensaje']);
            $this->vista = VISTA_FORMULARIO_MODIFICAR_PROFESORES;
            return $this->modeloProfesor->consultaDatosProfesor();
        }
        public function modificarProfesor(){
            session_start();
            $_SESSION['mensaje'] = $this->modeloProfesor->modificarProfesor();
            header('Location: '.PROCESO_LISTADO_PROFESORES);
        }

        public function borrarProfesor(){
            session_start();
            $_SESSION['mensaje'] = $this->modeloProfesor->borrarProfesor();
            header('Location: '.PROCESO_LISTADO_PROFESORES);
        }

        public function formularioEscogerCursoProfesor(){
            session_start();
            $this->mensaje = $_SESSION['mensaje'] ?? '';
            unset($_SESSION['mensaje']);
            $this->vista = VISTA_FORMULARIO_ESCOGER_CURSO_PROFESOR;
        }
        public function formularioAsignarProfesorAsignatura(){
            session_start();
            $this->mensaje = $_SESSION['mensaje'] ?? '';
            unset($_SESSION['mensaje']);
            $this->vista = VISTA_FORMULARIO_ASIGNAR_PROFESOR_ASIGNATURA;
        }
        public function asignarProfesor(){
            session_start();
            $_SESSION['mensaje'] = $this->modeloProfesor->asignarProfesor();
            header('Location: '.PROCESO_LISTADO_PROFESORES);
        }
    }
?>