<?php
//este archivo es el primero q lee
//todo navegador
//todas la paginas web lo tienen
//el nombre es con index.php, no se cambia, ni se edita


//aqui se lee las variables GET
// RECOMENDACION crear las variables PHP con el mismo nombre de las variabesl GET o POST
//isset es in if que indica "Si existes entonces"
// ? lado positivo del if
// : sino el lado negativo del if, asigna valor nullo
$accion= isset ($_GET['accion'])? $_GET['accion']: null;

echo "el valor de mi variable accion es: ".$accion;

//el punto indica concatenar, sin espacios


//este es un archivo que se incluye en el codigo del index
include("menu.php");


//agregar un switch para mostrar informacion dinamica
// en cada case lee el valor de la variable accion
switch ($accion)//accion indica el archivo PHP a leer
{
	// Casos de Compras
	case 'verListaCompras':
		//aqui se agrega el archivo php a desplegar
		include("compras/ListaCompras.php");
		break;
		
		case 'EliminarCompras':
		//aqui se agrega el archivo PHP a desplegar
		include("compras/EliminarCompras.php");
	    break;
		
		case 'ModificarCompras':
		//aqui se agrega el archivo php a desplegar
		include("compras/modificarCompras.php");
		break;
		
		case 'verFormModificarCompras':
		//aqui se agrega el archivo php a desplegar
		include("compras/FormModificarCompras.php");
		break;
		
		case 'verFormRegistrarCompra':
        include("compras/FormRegistrarCompra.php");
        break;
		
		default:
			//aqui se agrega el archivo php a desplegar
		include("Home.php");
		break;

		
		// Casos de Bibliotecas Personales
		case 'verListaBibliotecas':
		include("bibliotecas/ListaBibliotecas.php");
		break;
		
		case 'EliminarBibliotecas':
		//aqui se agrega el archivo PHP a desplegar
		include("bibliotecas/EliminarBibliotecas.php");
	    break;
		
		case 'ModificarBibliotecas':
		//aqui se agrega el archivo php a desplegar
		include("bibliotecas/modificarBibliotecas.php");
		break;
		
		case 'verFormModificarBibliotecas':
		//aqui se agrega el archivo php a desplegar
		include("bibliotecas/FormModificarBibliotecas.php");
		break;
		
		case 'verFormRegistrarBibliotecas':
        include("bibliotecas/FormRegistrarBibliotecas.php");
        break;


		// Casos de facturas
			case 'verListaFacturas':
		include("facturas/ListaFacturas.php");
		break;
		
		case 'EliminarFacturas':
		//aqui se agrega el archivo PHP a desplegar
		include("facturas/EliminarFacturas.php");
	    break;
		
		case 'ModificarFacturas':
		//aqui se agrega el archivo php a desplegar
		include("facturas/modificarFacturas.php");
		break;
		
		case 'verFormModificarFacturas':
		//aqui se agrega el archivo php a desplegar
		include("facturas/FormModificarFacturas.php");
		break;
		
		case 'verFormRegistrarFacturas':
        include("facturas/FormRegistrarFacturas.php");
        break;


		//Casos de ediciones de juegos
			case 'verListaEdiciones':
		include("ediciones/ListaEdiciones.php");
		break;
		
		case 'EliminarEdicion':
		//aqui se agrega el archivo PHP a desplegar
		include("ediciones/EliminarEdicion.php");
	    break;
		
		case 'ModificarEdicion':
		//aqui se agrega el archivo php a desplegar
		include("ediciones/modificarEdicion.php");
		break;
		
		case 'verFormModificarEdicion':
		//aqui se agrega el archivo php a desplegar
		include("ediciones/FormModificarEdicion.php");
		break;
		
		case 'verFormRegistrarEdicion':
        include("ediciones/FormRegistrarEdicion.php");
        break;
	
	break;
	
}
//escribir el nombre del archivo externo de forma exacta
//este es un archivo que se incluye en el codigo del index
include("pie_pagina.php");
?>
<!--En todas las paginas web solo hay un h1-->
<!--TODAS LAS PAGINAS WEB DEBEN TENER ENCABEZADO(informacion de la pagina web)-->




