<?php
require_once '../interfaces/ICategoria.php';
require_once '../entidades/Categoria.php';
require_once '../logica/LCategoria.php';

$log = new LCategoria();
$log->borrar($_GET['idcat']);

header("Location: cargarcategoria.php");
exit();
?>
