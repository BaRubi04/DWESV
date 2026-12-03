<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="<?php echo ESTILOS; ?>">
        <title>Listado Profesores</title>
    </head>
    <body>
        <nav>
            <a href="<?php echo PROCESO_LISTADO_ASIGNATURAS ?>">Asignaturas</a>
            <a href="<?php echo PROCESO_LISTADO_PROFESORES; ?>">Profesores</a>
            <a href="<?php echo PROCESO_FORMULARIO_INICIO_SESION ?>">Usuarios</a>
            <a href="<?php echo PROCESO_CONTROL_HORARIO; ?>">Horario</a>
        </nav>
        <h2><?php if(isset($_SESSION["usuario"])) echo 'Inición sesiada: <i><u>'.$_SESSION["usuario"].'</u></i>'; ?></h2>
        <h1>Listado profesores</h1>
        <h3 class="textoAdvertencia"><?php echo $objC->mensaje ?></h3>
        <div class="cajaMolona">
            <?php
                foreach($datos as $fila){
                    echo '<div class="cajitaFlex">';
                        echo '<p class="parrafoListadoAsignaturas">'.$fila['nombre'].', '.$fila['siglas'].', '.$fila["correo"].', etapa principal: '.$fila['etapa_principal'].', '.($fila["tutor"] == 1 ? "Es tutor" :  "No es tutor").'</p>';
                        echo '<a class="botonMolon" href="'.PROCESO_BORRAR_PROFESOR.$fila['idProfesor'].'">🗑️</a>';
                        echo '<a class="botonMolon" href="'.PROCESO_FORMULARIO_MODIFICACION_PROFESORES.$fila['idProfesor'].'">🛠️</a>';
                        echo '<a class="botonMolon" href="'.PROCESO_FORMULARIO_ESCOGER_CURSO_PROFESOR.$fila['idProfesor'].'">📒</a>';
                    echo '</div>';
                }
            ?>
        </div>
        <a class="botonMolon" href="<?php echo PROCESO_FORMULARIO_ALTA_PROFESORES ?>" target="_blank">Añadir profesor</a>
    </body>
</html>