<?php 



Class ControladorReservas
{


	/*======================================
	=            Mostrar Reservas            =
	======================================*/
	
	
	
	static public function ctrMostrarReservas($id)
	{
		$tabla1="habitaciones";

		$tabla2="reservas";
		$tabla3="categoria";

		$respuesta = ModeloReservas::mdlMostrarReservas($tabla1,$tabla2,$tabla3,$valor);

		return $respuesta;

	}
	/*=====  End of Mostrar Reservas  ======*/
	
}
?>

