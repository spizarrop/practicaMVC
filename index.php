<?php
require_once "config/conexionDB.php";
require_once "controlador/profesor.php";

$conexion = new mysqli(SERVER, USER, PASS, DB);
$controller = new Profesor($conexion);

$accion = $_GET['accion'] ?? 'listar';

switch($accion) {

    case 'listar':
        $controller->listar();
        break;

    case 'modificar':
        $controller->modificar();
        break;

    case 'procesarModificar':
        $controller->procesarModificar();
        break;

    case 'eliminar':
        $controller->eliminar();
        break;

    case 'procesarEliminar':
        $controller->procesarEliminar();
        break;

    default:
        $controller->listar();
        break;
}
?>
