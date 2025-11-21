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
        <?php
            require_once '../entidades/Familia.php';
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/IFamilia.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LFamilia.php';
            require_once '../logica/LCategoria.php';
            $log=new LFamilia();
            $familias=$log->cargar();
        ?>
        <h1>Insercion de categorias</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeholder="Ingrese Nombre">
            <select name="cbxIdf">
                <option value="0">Seleccione</option>
                <?php
                    foreach($familias as $f){   
                ?>
                <option value="<?=$f->getIdFamilia()?>"><?=$f->getNombre()?></option>
                <?php
                    }
                ?>
            </select>
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>

<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    if($_POST){
        $cat=new Categoria();
        $cat->setNombre($_POST['txtNom']);
        $cat->setIdFamilia($_POST['cbxIdf']);
        $log=new LCategoria();
        $log->guardar($cat);
        header('Location: cargarcategoria.php');
    }
?>