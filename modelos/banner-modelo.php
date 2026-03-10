<?php 


require_once "conexion.php";


Class ModeloBanner
{
	/*======================================
	=            mostrar banner            =
	======================================*/
	
	
	static public function mdlMostrarBanner($tabla)
	{

	$conexion = Conexion::conectar()->prepare("Select * from $tabla");


	$conexion -> execute();


	return $conexion->fetchAll();



	}
	
	/*=====  End of mostrar banner  ======*/




}