<?php

/**
 * @version Coloquen la fecha mmyyyy
 * @author Coloquen su nombre completo
 * @description Descripción de lo que hace tu archivo
 */

require_once 'models/ActorModel.php';

// Instancia de la clase ActorModel
$actors = new ActorModel();

/*
 * Llamando al método getActors(), el valor retornado lo asignamos a una variable
 * que ahora será el array asociativo devuelto por este método
 */
$datos = $actors->getActors();

// Llamando a la vista
require_once 'views/actor_view.php';

?>
