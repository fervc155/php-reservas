<?php 


require_once "conexion.php";


Class ModeloRestaurante
{
	/*======================================
	=            mostrar Restaurante            =
	======================================*/
	
	
	static public function mdlMostrarRestaurante($tabla)
	{

	$conexion = Conexion::conectar()->prepare("Select * from $tabla");


	$conexion -> execute();


	return $conexion->fetchAll();



	}
	
	/*=====  End of mostrar Restaurante  ======*/




}