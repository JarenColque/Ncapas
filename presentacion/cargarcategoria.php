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
        <h1>Módulo de Categoria</h1>
        <hr>
        <a href="guardarcategoria.php">Crear Nuevo</a>
        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';
            $log=new LCategoria();
            $categorias= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>IdFamilia</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($categorias as $cat){
                ?> 
                <tr>
                    <td><?=$cat->getIdcategoria()?></td>
                    <td><?=$cat->getNombre()?></td>
                    <td><?=$cat->getIdfamilia()?></td>

                    <td><a href="modificarcategoria.php?idcat=<?=$cat->getIdcategoria()?>">Modificar</a></td>
                    <td><a href="borrarcategoria.php?idcat=<?=$cat->getIdcategoria()?>">Borrar</a>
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