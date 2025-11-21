<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Categoria</title>
    <link rel="stylesheet" href="../Apariencia/Estilo.css">
</head>
<body>
    <div>
        <h1>Modificar Categoria</h1>
        <hr>

        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';

            $log = new LCategoria();
            $cat = $log->obtenerPorId($_GET['idcat']);

            if($_POST){
                $cat->setNombre($_POST['txtNom']);
                $cat->setIdfamilia($_POST['txtIdf']);
                $log->modificar($cat);

                header("Location: cargarcategoria.php");
                exit();
            }
        ?>

        <form action="" method="post">
            <input type="text" name="txtNom" value="<?=$cat->getNombre()?>">
            <input type="text" name="txtIdf" value="<?=$cat->getIdfamilia()?>">
            <br>
            <input type="submit" value="Actualizar">
        </form>
    </div>
</body>
</html>
