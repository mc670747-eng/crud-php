<?php
    include "Crud.php";

    $id = $_GET['id'];
    $Crud = new Crud();
    if ($Crud->eliminar($id)) {
        header('location: index.php');
    } else {
        echo "no se puede eliminar";
    }
?>