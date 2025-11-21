<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Cliente</title>
    <link rel="stylesheet" href="../Apariencia/Estilo.css">
</head>
<body>
    <div>
        <h1>Modificar Cliente</h1>
        <hr>

        <?php
            require_once '../entidades/Cliente.php';
            require_once '../interfaces/ICliente.php';
            require_once '../logica/LCliente.php';

            $log = new LCliente();
            $cli = $log->obtenerPorId($_GET['idcli']);


            if($_POST){
                $cli->setNombres($_POST['txtNom']);
                $cli->setApellidos($_POST['txtApe']);
                $cli->setDni($_POST['txtDni']);
                $log->modificar($cli);

                header("Location: cargarcliente.php");
                exit();
            }
        ?>

        <form action="" method="post">
            <input type="text" name="txtNom" value="<?=$cli->getNombres()?>">
            <input type="text" name="txtApe" value="<?=$cli->getApellidos()?>">
            <input type="text" name="txtDni" value="<?=$cli->getDni()?>">
            <br>
            <input type="submit" value="Actualizar">
        </form>
    </div>
</body>
</html>
