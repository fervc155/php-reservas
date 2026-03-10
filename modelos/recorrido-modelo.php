<?php 


require_once "conexion.php";


Class ModeloRecorrido
{
	/*======================================
	=            mostrar Recorrido            =
	======================================*/
	
	
	static public function mdlMostrarRecorrido($tabla)
	{

	$conexion = Conexion::conectar()->prepare("Select * from $tabla");


	$conexion -> execute();


	return $conexion->fetchAll();



	}
	
	/*=====  End of mostrar Recorrido  ======*/




}