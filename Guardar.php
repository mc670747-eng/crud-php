<?php

include "Crud.php";

$nombre = $_POST["nombre"];

$Crud = new Crud();

if($Crud->guardar($nombre)){
    header("location: index.php");
}else{
    echo "No se guardó";
}

?>