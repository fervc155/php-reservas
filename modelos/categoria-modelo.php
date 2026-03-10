<?php 


require_once "conexion.php";


Class ModeloCategoria
{
	/*======================================
	=            mostrar Categoria            =
	======================================*/
	
	
	static public function mdlMostrarCategoria($tabla)
	{

	$conexion = Conexion::conectar()->prepare("Select * from $tabla");


	$conexion -> execute();


	return $conexion->fetchAll();



	}
	
	/*=====  End of mostrar Categoria  ======*/




}