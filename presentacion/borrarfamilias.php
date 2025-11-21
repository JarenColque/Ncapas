<?php
require_once '../interfaces/IFamilia.php';
require_once '../entidades/Familia.php';
require_once '../logica/LFamilia.php';

$log = new LFamilia();
$log->borrar($_GET['idfam']);

header("Location: cargarfamilias.php");
exit();
?>
