<?php


/*=====================================
=            controladores            =
=====================================*/




require_once "./controladores/plantilla.controlador.php";
require_once "./controladores/ruta.controlador.php";
require_once "./controladores/banner-controlador.php";
require_once "./controladores/planes-controlador.php";
require_once "./controladores/categoria-controlador.php";
require_once "./controladores/recorrido-controlador.php";
require_once "./controladores/restaurante-controlador.php";

require_once "./controladores/habitaciones-controlador.php";

require_once "./controladores/reservas-controlador.php";




/*=====  End of controladores  ======*/


/*===============================
=            Modelos            =
===============================*/

require_once "./modelos/banner-modelo.php";
require_once "./modelos/planes-modelo.php";
require_once "./modelos/categoria-modelo.php";
require_once "./modelos/recorrido-modelo.php";
require_once "./modelos/restaurante-modelo.php";
require_once "./modelos/habitaciones-modelo.php";

require_once "./modelos/reservas-modelo.php";


/*=====  End of Modelos  ======*/


$plantilla = new ControladorPlantilla();
$plantilla -> ctrPlantilla();
