<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_app('includes/restringidoAdmin.php');
$legajo = $_GET['legajo'];

require app_path('config/db.php');

$consulta="DELETE FROM profesores WHERE legajo = $legajo;";
$resultado = mysqli_query($conexion,$consulta) or app_die($conexion);

if(is_object($resultado))
    mysqli_free_result($resultado);

mysqli_close($conexion);

header("Location: ../panelAdminDocentes.php?msg=".urlencode("El docente fue eliminado correctamente"));
exit();

?>
