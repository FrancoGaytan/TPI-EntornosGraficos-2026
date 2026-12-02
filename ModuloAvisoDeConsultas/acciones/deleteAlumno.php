<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_app('includes/restringidoAdmin.php');

$legajo = (int) ($_GET['legajo'] ?? 0);
require app_path('config/db.php');

$baja = $conexion->prepare('DELETE FROM alumnos WHERE legajo = ?');
$baja->bind_param('i', $legajo);
$baja->execute() or app_die($conexion);
mysqli_close($conexion);

header('Location: ../panelAdminAlumnos.php?msg=' . urlencode('El alumno fue eliminado correctamente'));
exit();
