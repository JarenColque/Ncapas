<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Familia</title>
    <link rel="stylesheet" href="../Apariencia/Estilo.css">
</head>
<body>
    <div>
        <h1>Modificar Familia</h1>
        <hr>

        <?php
            require_once '../entidades/Familia.php';
            require_once '../interfaces/IFamilia.php';
            require_once '../logica/LFamilia.php';


            $log = new LFamilia();
            $fam = $log->obtenerPorId($_GET['idfam']);


            if($_POST){
                $fam->setNombre($_POST['txtNom']);
                $fam->setDescripcion($_POST['txtDes']);
                $log->modificar($fam);

                header("Location: cargarfamilias.php");
                exit();
            }
        ?>

        <form action="" method="post">
            <input type="text" name="txtNom" value="<?=$fam->getNombre()?>">
            <input type="text" name="txtDes" value="<?=$fam->getDescripcion()?>">
            <br>
            <input type="submit" value="Actualizar">
        </form>
    </div>
</body>
</html>
