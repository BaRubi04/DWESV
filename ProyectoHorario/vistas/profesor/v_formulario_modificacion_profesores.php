<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo ESTILOS; ?>">
    <title>Formulario Modificar profesor</title>
</head>
<body>
    <nav>
        <a href="<?php echo PROCESO_LISTADO_ASIGNATURAS ?>">Asignaturas</a>
        <a href="<?php echo PROCESO_LISTADO_PROFESORES; ?>">Profesores</a>
        <a href="<?php echo PROCESO_FORMULARIO_INICIO_SESION ?>">Usuarios</a>
        <a href="<?php echo PROCESO_CONTROL_HORARIO; ?>">Horario</a>
    </nav>
    <h2><?php if(isset($_SESSION["usuario"])) echo 'Inición sesiada: <i><u>'.$_SESSION["usuario"].'</u></i>'; ?></h2>
    <h1>Modificar profesor</h1>
    <form class="formMediano" action="<?php echo PROCESO_MODIFICAR_PROFESOR ?>" method="POST">
        <div>
            <input class="inputForm" type="text" name="idProfesor" value="<?php echo $_GET["id"]; ?>" hidden>
            <label class="labelsFlotantes" for="nombre">Nombre: </label><input class="inputForm" type="text" name="nombre" value="<?php echo $datos["nombre"];?>">
            <label class="labelsFlotantes" for="nombreApellidos">Apellidos: </label><input class="inputForm" type="text" name="nombreApellidos" value="<?php echo $datos["nombreApellidos"]; ?>">
            <label class="labelsFlotantes" for="siglas">Siglas: </label><input class="inputForm" type="text" name="siglas" value="<?php echo $datos["siglas"]; ?>">
            <label class="labelsFlotantes" for="correo">Correo: </label><input class="inputForm" type="text" name="correo" value="<?php echo $datos["correo"]; ?>">
            <h3>Etapas</h3>
                <label class="labelsFlotantes" for="C">Ciclos: </label><input type="radio" class="radioEstilado" name="etapa_principal" value="C">
                <label class="labelsFlotantes" for="B">Bachiller: </label><input type="radio" class="radioEstilado" name="etapa_principal" value="B">
                <label class="labelsFlotantes" for="E">ESO: </label><input type="radio" class="radioEstilado" name="etapa_principal" value="E">
            <label class="labelsFlotantes" for="tutor">Es tutor?: </label><input type="checkbox" class="checkEstilado" name="tutor" value="<?php echo $datos["tutor"]; ?>">
            <input type="submit">
        </div>
    </form>
</body>
</html>