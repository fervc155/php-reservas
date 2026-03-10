<?php 


require_once "conexion.php";


Class ModeloReservas
{
	/*======================================
	=            mostrar Reservas            =
	======================================*/
	
	
	static public function mdlMostrarReservas($tabla1,$tabla2,$tabla3,$valor)
	{

	$conexion = Conexion::conectar()->prepare("Select $tabla.*,$tabla2.*, $tabla3.* From $tabla1 INNER JOIN $tabla2 ON $tabla1.id_h =$tabla2.id_habitacion INNER JOIN $tabla3 ON $tabla1.tipo_h = $tabla3.id WHERE id_h= :id");


	$conexion->bindParam(":id",$valor,PDO::PARAM_STR);




	$conexion -> execute();


	return $conexion->fetchAll();



	}
	
	/*=====  End of mostrar Reservas  ======*/




}