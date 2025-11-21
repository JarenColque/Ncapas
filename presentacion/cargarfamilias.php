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
        <a href="guardarfamilia.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Familia.php';
            require_once '../interfaces/IFamilia.php';
            require_once '../logica/LFamilia.php';
            $log=new LFamilia();
            $familias= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($familias as $fam){
                ?> 
                <tr>
                    <td><?=$fam->getIdFamilia()?></td>
                    <td><?=$fam->getNombre()?></td>
                    <td><?=$fam->getDescripcion()?></td>

                    <td><a href="modificarfamilia.php?idfam=<?=$fam->getIdFamilia()?>">Modificar</a></td>
                    <td><a href="borrarfamilias.php?idfam=<?=$fam->getIdFamilia()?>">Borrar</a>
</td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
        <br>
        <button class="boton" onclick="location.href='../index.html'">Volver al Inicio</button> 
    </div>
</body>
</html>