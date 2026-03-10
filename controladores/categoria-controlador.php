<?php 



Class ControladorCategoria
{


	/*======================================
	=            Mostrar Categoria            =
	======================================*/
	
	
	
	static public function ctrMostrarCategoria()
	{

		$tabla="categoria";


		$respuesta = ModeloCategoria::mdlMostrarCategoria($tabla);

		return $respuesta;

	}
	/*=====  End of Mostrar Categoria  ======*/
	
}
?>

