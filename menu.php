<!--en toda pagina web se debe agregar los metadatos-->
<!DOCTYPE html>
<html><!--esta etiqueta es donde se despliega TODA LA INFORMACION-->

	<!--estos son los meta datos de la pagina web-->
	<head><!--ENCABEZADO, contiene la info de la pag web-->
	     <meta charset="UTF-8"><!--identificar el estilo de escritura-->
		 <meta name="description" content="Pagina web sobre las grandes aventuras de los linces del 58"><!--de que trata la pag web-->
		 <meta name ="author" content="Alan Jair Cabrera Garcia"><!--nombre del autor-->
		 <meta name ="keyword" content="cafeteria,Cetis58,cafe,pan"><!--nombre del autor-->
		 
		 <!--agregar favicon-->
		 <!--en href se escribe la ruta donde esta guardado el favicon-->
			<link rel="icon" href="favicon.ico" type="image/x-icon"/>
			<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
			
			
			
			<!--este es el titulo de la pag web-->
			<title>Yupilandia404</title>
			
			<!--agregar diseño, tipografia                     estilos es una carpeta donde se guardan todos los diseños-->
			<link rel="stylesheet" type="text/css" href="estilos/formulario.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/tabla.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/miEstilo.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/login.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/tablaadmin.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/menu.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/producto.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/carrusel.css"/>

		 
		 
	</head>
	<body>   <!--etiqueta que muestra TODO el contenido de la pagina-->
	
	<!--mostrar listas hay dos tipos-->
	<!--listas ordenadas, son donde aparecen numeros-->
	<!--listas  no ordenadas, solo aparece un punto-->
	
	
	
		<h2>cOMPRA JUEGUITOS PLS</h2>

		<!--LISTA NO ordenadas-->
	<ul>
			<li>Lo que ofrecemos:<!--este es un submenu-->
				<ul>
			         <li>Juegos</li>
			         <li>Clasificaciones</li>
			         <li>Generos</li>
			         <li>Ofertas</li>
				</ul>
			</li><!--Aqui termina el sub menu de productos-->
		
			
		</li>
		<!--Tipo de envio de datos-->
		<!--GET, informacion visible, se visualiza en la barra de direcciones o en los links/enlaces-->
		<!--POST, informacion NO visible,esta se envia en los formularios (la info se envie encriptada)-->
		
		<!--Tipos de lectura de datos-->
		<!--GET,Solo lee la informacion visible-->
		<!--POST, solo lee la informacion no visible-->
		<!--REQUEST, lee la informacion visible y NO visible-->
		
		     <!--Para leer los informacion visible (GET)se nevcesita guardar los datos en variables, CADA VARIABLE GUARDA SOLO UN DATO-->
		     <!--
			 -si hay 2 o mas variables, se separa con el simbolo &
			 - el valor de la variable se asigna con el signo =
			 -el simbolo ? indica  la presencia de variables en el link
			     
			 accion es mi variable que indica que archivo PHP voy a desplegar
			 -->
	 <div id="header">
			<div id="logo">
			<img src = "images/logo.png"/>
			</div>
			<div id="DatosAlumno">
			<b>----Carrillo Fuentes Carlos Alfredo ----</b> 
			</div>
			<h1>404 STORE WELCOME BIENVENIDOS HOLAAAAAAA QWQ<h1>
			<div id="menu">
			 		<ul>
				  		<li><a href="http://localhost/Proyecto_404/"> Inicio </li> </a>
							<li>Compras
		        				<ul> 
				   			  		<li> <a href="http://localhost/Proyecto_404/?accion=verListaCompras">Lista Compras</a> </li>
				   			 		 <li> <a href="http://localhost/Proyecto_404/?accion=verFormRegistrarCompra">Formulario registrar Compra</a> </li>
								</ul>
							</li>	

					        <li>Bibliotecas 
								<ul>
										<li> <a href="http://localhost/Proyecto_404/?accion=verListaBibliotecas">Lista Bibliotecas</a> </li>
										<li> <a href="http://localhost/Proyecto_404/?accion=verFormRegistrarBibliotecas">Formulario Registrar Bibliotecas </a> </li>
								</ul>
							</li>
					
							<li>Facturas
								<ul>
										<li> <a href="http://localhost/Proyecto_404/?accion=verListaFacturas">Lista Facturas</a> </li>
										<li> <a href="http://localhost/Proyecto_404/?accion=verFormRegistrarFacturas">Formulario registrar Facturas</a> </li>
								</ul>
							</li>
						
							<li>Ediciones 
								<ul>
										<li> <a href="http://localhost/Proyecto_404/?accion=verListaEdiciones">Lista Ediciones de Juego</a> </li>
										<li> <a href="http://localhost/Proyecto_404/?accion=verFormRegistrarEdicion">Formulario registrar Ediciones de Juego</a> </li>
								</ul>
							</li>
					</ul>	
			</div>	
	  </div>

	










