<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_app('includes/restringidoDocente.php');

$id = (int) ($_GET['id'] ?? 0);
$legajo = (int) $_SESSION['legajo'];
require app_path('config/db.php');

$baja = $conexion->prepare('DELETE FROM consultas WHERE id = ? AND id_profesor = ?');
$baja->bind_param('ii', $id, $legajo);
$baja->execute() or app_die($conexion);
mysqli_close($conexion);

header('Location: ../misConsultasDoc.php?msg=' . urlencode('La consulta fue eliminada correctamente'));
exit();
