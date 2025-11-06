<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Módulos</title>
</head>
<body>
    <h1>Módulos del curso</h1>
        <?php
        $modulos = [
            "desarrollo en Entrorno Servidor",
            "desarrollo Web en Entorno Cliente",
            "Diseño de Interfaces Web",
        ];
        $modulos[0] = "DESARROLLO EN ENTORNO SERVIDOR";
        $modulos[] = "IPE2";
        print_r($modulos);
        ?>
</body>
</html>
