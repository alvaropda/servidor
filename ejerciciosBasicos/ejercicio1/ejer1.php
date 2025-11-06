<?php
$modulos = ["cliente", "modulo", "servidor"]; //crear array
echo $modulos[1];
$modulos[1] = "base de datos"; //modificar array
echo $modulos[1];
$modulos[] = "redes"; //añadir elemento al array
echo count($modulos); //contar elementos del array
?>



