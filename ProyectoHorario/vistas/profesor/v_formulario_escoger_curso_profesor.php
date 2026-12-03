<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo ESTILOS; ?>">
    <title>ASIGNACIÓN DE PROFESOR A ASIGNATURA</title>
</head>
<body>
    <nav>
        <a href="<?php echo PROCESO_LISTADO_ASIGNATURAS ?>">Asignaturas</a>
        <a href="<?php echo PROCESO_LISTADO_PROFESORES; ?>">Profesores</a>
        <a href="<?php echo PROCESO_FORMULARIO_INICIO_SESION ?>">Usuarios</a>
        <a href="<?php echo PROCESO_CONTROL_HORARIO; ?>">Horario</a>
    </nav>
    <h2><?php if(isset($_SESSION["usuario"])) echo 'Inición sesiada: <i><u>'.$_SESSION["usuario"].'</u></i>'; ?></h2>
    <h1>ASIGNACIÓN</h1>
    <h2>Selecciona el curso: </h2>
    <form action="<?php echo PROCESO_FORMULARIO_ESCOGER_CURSO_PROFESOR ?>" class="formSeleccionCurso" method="POST">
        <select class="desplegableForm" name="curso">
            <?php 
                foreach($datos as $fila)
                    echo '<option value="'.$fila["idCurso"].'">'.$fila["nombre"].'</option>';
            ?>
        </select><br>
        <input type="text" name="idProfesor" value="<?php echo $_GET["id"]; ?>" hidden>
        <input type="submit">
    </form>
</body>
</html>