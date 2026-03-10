
/*----------  colocar activo el primer boton  ----------*/


var EnlaceHabitaciones  = $(".cabeceraHabitacion ul.nav li.nav-item a");
var tituloBtn=[];

for(i=0;i<EnlaceHabitaciones.length;i++)
{


	$(EnlaceHabitaciones[i]).removeClass("active");
	$(EnlaceHabitaciones[i]).children("i").remove();

	tituloBtn[i] = $(EnlaceHabitaciones[i]).html();
}

$(EnlaceHabitaciones[0]).addClass("active");
$(EnlaceHabitaciones[0]).html('<i class="fas fa-chevron-right"></i>'+ tituloBtn[0]);


/*----------  enlaces habitaciones  ----------*/



let _html="";
$(document).ready(function()
{



	for(i=0;i<EnlaceHabitaciones.length;i++)
	{
		$(EnlaceHabitaciones[i]).click(function(e)
		{


			e.preventDefault();
			for(j=0;j<EnlaceHabitaciones.length;j++)
			{


				$(EnlaceHabitaciones[j]).removeClass("active");
				$(EnlaceHabitaciones[j]).children("j").remove();


			}





			var orden = $(this).attr("orden");
			var ruta = $(this).attr("ruta");


			$(EnlaceHabitaciones[orden]).addClass("active");
			$(EnlaceHabitaciones[orden]).html('<i class="fas fa-chevron-right"></i>'+ tituloBtn[orden]);

		/*============================
		=            ajax            =
		============================*/
		
		var datos = new FormData();

		var listaSlide = $(".slideHabitaciones .slide-inner .slide-area");



		listaSlide.html('');

		datos.append("ruta",ruta);
		$.ajax({

			url: _URL+"ajax/habitaciones.ajax.php",
			method:"POST",
			data:datos,
			cache:false,
			contentType:false,
			processData:false,
			dataType:"json",
			success:function(data)
			{

				var galeria =  JSON.parse(data[orden]['galeria']);
				

				_html='<li><img class="img-fluid" src="'+_SERVIDOR+galeria[galeria.length-1] +'"></li>';

				
				
				for(g=1;g<galeria.length;g++)
				{

					_html+='<li><img class="img-fluid" src="'+_SERVIDOR+galeria[g-1] +'"></li>';

				}

				_html+='<li><img class="img-fluid" src="'+_SERVIDOR+galeria[0] +'"></li>';


				listaSlide.html(_html);

				$('.slideHabitaciones').jdSlider( {

					isSliding: true,
					isAuto: true,
					isLoop: true,
					isDrag: true,
					interval: 3000,
					isCursor: false,
					margin:0,
					timingFunction: 'ease',
					easing: 'swing'


				});
				



				$(".videoHabitaciones iframe").attr("src", "https://www.youtube.com/embed/"+data[orden]['video']);

				$("#myPano").attr("back", _SERVIDOR+data[orden]['recorrido_virtual']);

				$(".descripcionHabitacion h1").html(data[orden]['estilo']+" "+data[orden]['tipo_h']);


				$(".d-habitacion").html(data[orden]['descripcion_h']);
				$("input[name='id-habitacion']").html(data[orden]['id_h']);
			}

		});


		
		

	})
	}


})