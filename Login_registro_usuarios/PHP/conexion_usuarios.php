<?php
$conexion = mysqli_connect("localhost", "root", "", "login_register_db_2");

    if ($conexion) {
        echo "Conectado exitosamente";
    } else {
        echo "No se pudo conectar";
    }
?>