<?php 



Class ControladorPlanes
{


	/*======================================
	=            Mostrar Planes            =
	======================================*/
	
	
	
	static public function ctrMostrarPlanes()
	{

		$tabla="plan";


		$respuesta = ModeloPlanes::mdlMostrarPlanes($tabla);

		return $respuesta;

	}
	/*=====  End of Mostrar Planes  ======*/
	
}