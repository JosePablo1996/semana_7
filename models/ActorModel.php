<?php

/**
 * @version Coloquen la fecha mmyyyy
 * @author Coloquen su nombre completo
 * @description Descripción de lo que hace tu archivo
 */

class ActorModel
{
    private $db;
    private $actors;

    public function __construct()
    {
        $this->db = BaseDatos::conectar();
        $this->actors = array();
    }

    public function getActors()
    {
        $query = mysqli_query($this->db, "SELECT * FROM actor LIMIT 30");

        if ($query == false) { //Si nos genera un error
            echo "Sentencia incorrecta llamando a la tabla: actor";
        } else {
            while ($fila = mysqli_fetch_assoc($query)) {
                $this->actors[] = $fila;
            }
        }

        mysqli_free_result($query);

        // Cerramos la conexion a la base de datos
        BaseDatos::desconectar($this->db);

        // Devolvemos el array que trataremos luego en la vista
        return $this->actors;
    }
}

?>
