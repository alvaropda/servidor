<?php
if (isset($_POST["nombre"])){
    echo "Datos recibidos (con foreach):\n";

    foreach ($_POST as $clave => $valor) {
        echo "$clave: $valor\n";
    }
}
?>