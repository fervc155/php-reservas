<?php 



Class ControladorHabitaciones
{


	/*======================================
	=            Mostrar Habitaciones            =
	======================================*/
	
	
	
	static public function ctrMostrarHabitaciones($valor)
	{

		$tabla2="habitaciones";
		$tabla="categoria";


		$respuesta = ModeloHabitaciones::mdlMostrarHabitaciones($tabla,$tabla2,$valor);

		return $respuesta;

	}
	/*=====  End of Mostrar banner  ======*/
	
}
?>

