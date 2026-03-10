<?php 


require_once "conexion.php";


Class ModeloHabitaciones
{
	/*======================================
	=            mostrar Habitaciones            =
	======================================*/
	
	
	static public function mdlMostrarHabitaciones($tabla,$tabla2, $valor)
	{

	$conexion = Conexion::conectar()->prepare("Select $tabla.*,$tabla2.* From $tabla, $tabla2 WHERE habitaciones.tipo_h = categoria.id AND categoria.ruta= :ruta");


	$conexion->bindParam(":ruta",$valor,PDO::PARAM_STR);




	$conexion -> execute();


	return $conexion->fetchAll();



	}
	
	/*=====  End of mostrar Habitaciones  ======*/




}