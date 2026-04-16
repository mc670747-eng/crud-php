<?php include "Crud.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRUD</title>
</head>
<body>

    <form action="guardar.php" method="post">
        <input type="text" name="nombre">
        <button>Guardar</button>
    </form>

    <table>
        <tr>
            <th>Nombre</th>
            <th>Actualizar</th>
            <th>Eliminar</th>
        </tr>

        <?php 
        $crud = new Crud();
        $datos = $crud->mostrar();

        foreach ($datos as $dato):
        ?>

        <tr>
            <form action="actualizar.php" method="post">
                <td>
                    <input type="hidden" name="id" value="<?php echo $dato['id']; ?>">
                    <input type="text" name="nombre" value="<?php echo $dato['nombre']; ?>">
                </td>

                <td>
                    <button type="submit">Actualizar</button>
                </td>

                <td>
                    <a href="eliminar.php?id=<?php echo $dato['id']; ?>">Eliminar</a>
                </td>
            </form>
        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>