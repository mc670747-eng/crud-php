<?php
require_once "Crud.php";

$crud = new Crud();

$id = $_POST['id'];
$nombre = $_POST['nombre'];

$crud->actualizar($id, $nombre);

header("Location: index.php");