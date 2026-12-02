<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_app('includes/restringidoAlumno.php');

$id = (int) ($_GET['id'] ?? 0);
$legajo = (int) $_SESSION['legajo'];

require app_path('config/db.php');

$baja = $conexion->prepare('DELETE FROM alumno_consulta WHERE id_consulta = ? AND legajo_alumno = ?');
$baja->bind_param('ii', $id, $legajo);
$baja->execute() or app_die($conexion);

if ($baja->affected_rows > 0) {
    $cupo = $conexion->prepare('UPDATE consultas SET cupo = cupo + 1 WHERE id = ?');
    $cupo->bind_param('i', $id);
    $cupo->execute() or app_die($conexion);
}

echo "<div class='alert alert-success' role='alert'>
La consulta fue cancelada correctamente
</div>";
require __DIR__ . '/../perfilAlumno.php';

mysqli_close($conexion);
