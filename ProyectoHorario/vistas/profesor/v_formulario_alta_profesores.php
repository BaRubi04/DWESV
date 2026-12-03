<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo ESTILOS; ?>">
    <title>Formulario Alta profesor</title>
</head>
<body>
    <nav>
        <a href="<?php echo PROCESO_LISTADO_ASIGNATURAS ?>">Asignaturas</a>
        <a href="<?php echo PROCESO_LISTADO_PROFESORES; ?>">Profesores</a>
        <a href="<?php echo PROCESO_FORMULARIO_INICIO_SESION ?>">Usuarios</a>
        <a href="<?php echo PROCESO_CONTROL_HORARIO; ?>">Horario</a>
    </nav>
    <h2><?php if(isset($_SESSION["usuario"])) echo 'Inición sesiada: <i><u>'.$_SESSION["usuario"].'</u></i>'; ?></h2>
    <h1>Añadir profesor</h1>
    <h3 class="textoAdvertencia"><?php echo $objC->mensaje ?></h3>
    <form class="formMediano" action="<?php echo PROCESO_ANADIR_PROFESOR ?>" method="POST">
        <div>
            <label class="labelsFlotantes" for="nombre">Nombre: </label><input class="inputForm" type="text" name="nombre">
            <label class="labelsFlotantes" for="nombreApellidos">Apellidos: </label><input class="inputForm" type="text" name="nombreApellidos">
            <label class="labelsFlotantes" for="siglas">Siglas: </label><input class="inputForm" type="text" name="siglas">
            <label class="labelsFlotantes" for="correo">Correo: </label><input class="inputForm" type="text" name="correo">
            <h3>Etapas</h3>
                <div class="divsLargos"><label class="labelsFlotantes" for="C">Ciclos: </label><input type="radio" class="radioEstilado" name="etapa_principal" value="C"></div>
                <div class="divsLargos"><label class="labelsFlotantes" for="B">Bachiller: </label><input type="radio" class="radioEstilado" name="etapa_principal" value="B"></div>
                <div class="divsLargos"><label class="labelsFlotantes" for="E">ESO: </label><input type="radio" class="radioEstilado" name="etapa_principal" value="E"></div>
            <div class="divsLargos"><label class="labelsFlotantes" for="tutor">Es tutor?: </label><input type="checkbox" class="checkEstilado" name="tutor"></div>
            <input type="submit">
        </div>
    </form>
</body>
</html>