<?php
require_once __DIR__ . '/bootstrap.php';
require app_path('config/db.php');

$legajo = (int) ($_SESSION['legajo'] ?? 0);
$materias = $conexion->prepare('SELECT m.id, m.nombre_materia
    FROM profesor_materia pm
    JOIN materias m ON m.id = pm.id_materia
    WHERE pm.legajo_profesor = ?
    ORDER BY m.nombre_materia');
$materias->bind_param('i', $legajo);
$materias->execute() or app_die($conexion);
$resultado = $materias->get_result();

if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        echo '<option value="' . (int) $row['id'] . '">' . app_h($row['nombre_materia']) . '</option>';
    }
} else {
    echo '<option disabled value="">No tenés cátedras asignadas</option>';
}
