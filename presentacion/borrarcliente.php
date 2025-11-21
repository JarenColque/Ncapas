<?php
require_once '../interfaces/ICliente.php';
require_once '../entidades/Cliente.php';
require_once '../logica/LCliente.php';

$log = new LCliente();
$log->borrar($_GET['idcli']);

header("Location: cargarcliente.php");
exit();
?>
