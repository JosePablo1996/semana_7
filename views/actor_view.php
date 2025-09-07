<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actores</title>
</head>
<body>
    <?php

    /**
     * @version Coloquen la fecha mmyyyy
     * @author Coloquen su nombre completo
     * @description Descripción de lo que hace tu archivo
     */

    // Creamos una variable tabla y la inicializamos con las etiquetas de apertura de la tabla y creamos la primera fila
    $tabla = "<table><tr><th>Código</th><th>Nombre</th><th>Apellido</th></tr>";

    foreach ($datos as $dato) {
        // Por cada elemento (llave, valor) del arreglo creamos una nueva fila de la tabla
        $tabla .= "<tr><td>" . $dato['actor_id'] . "</td><td>" . $dato['first_name'] . "</td><td>" . $dato['last_name'] . "</td></tr>";
    }

    // Cerramos las etiquetas de la tabla
    $tabla .= "</table>";

    echo "<h2>Número de carnet: COLOQUEN SU NUMERO DE CARNET</h2>";
    echo "<hr>";
    echo "<h3>Listado de actores</h3>";
    // Generamos el html por medio del echo
    echo $tabla;

    ?>
</body>
</html>
