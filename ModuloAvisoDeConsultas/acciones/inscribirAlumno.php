<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_app('includes/restringidoAlumno.php');

$idConsulta = (int) ($_GET['id'] ?? 0);
$legajo = (int) $_SESSION['legajo'];

require app_path('config/db.php');

$ins = $conexion->prepare('INSERT INTO alumno_consulta (legajo_alumno, id_consulta) VALUES (?, ?)');
$ins->bind_param('ii', $legajo, $idConsulta);
$ins->execute();

if (mysqli_errno($conexion) == 1062) {
    mysqli_close($conexion);
    header('Location: ../listadoConsultas.php?tipo=danger&msg=' . urlencode('Ya estas registrado a esta consulta.'));
    exit();
}
if ($ins->errno) {
    app_die($conexion);
}

$cupo = $conexion->prepare('UPDATE consultas SET cupo = cupo - 1 WHERE id = ? AND cupo > 0');
$cupo->bind_param('i', $idConsulta);
$cupo->execute() or app_die($conexion);
mysqli_close($conexion);

header('Location: ../listadoConsultas.php?tipo=success&msg=' . urlencode('La inscripción fue registrada correctamente.'));
exit();
