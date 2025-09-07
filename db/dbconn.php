<?php

/**
 * @version Coloquen la fecha mmyyyy
 * @author Coloquen su nombre completo
 * @description Descripción de lo que hace tu archivo
 */

require_once('config.php');

class BaseDatos
{
    private $conexion;

    public static function conectar()
    {
        // Se utiliza la forma orientada a objetos de mysqli para mayor seguridad y modernidad.
        $conexion = new mysqli(HOST, USER, PASS, DBNAME, PORT);

        // Se verifica si hay un error de conexión
        if ($conexion->connect_errno) {
            // Se muestra un mensaje de error más claro y se detiene la ejecución del script.
            die('Lo sentimos, no se pudo conectar con la base de datos ' . DBNAME . ' . Error: ' . $conexion->connect_error);
        }
        
        return $conexion;
    }

    public static function desconectar($conexion)
    {
        if ($conexion) {
            $conexion->close();
        }
    }
}

?>
