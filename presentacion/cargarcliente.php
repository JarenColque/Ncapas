<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../Apariencia/Estilo.css">
</head>
<body>
    <div>
        <h1>Módulo de Familias</h1>
        <hr>
        <a href="guardarcliente.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Cliente.php';
            require_once '../interfaces/ICliente.php';
            require_once '../logica/LCliente.php';
            $log=new LCliente();
            $clientes= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>DNI</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($clientes as $cli){
                ?> 
                <tr>
                    <td><?=$cli->getIdCliente()?></td>
                    <td><?=$cli->getNombres()?></td>
                    <td><?=$cli->getApellidos()?></td>
                    <td><?=$cli->getDni()?></td>

                    <td><a href="modificarcliente.php?idcli=<?=$cli->getIdCliente()?>">Modificar</a></td>
                    <td><a href="borrarcliente.php?idcli=<?=$cli->getIdCliente()?>">Borrar</a>
</td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
            <br>
            </table>
            <br>
            <button class="boton" onclick="location.href='../index.html'">Volver al Inicio</button>
    </div>
</body>
</html>