<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/notificar.php';
require_app('includes/restringidoDocente.php');

$id = (int) ($_POST['id'] ?? 0);
$motivo = trim($_POST['motivo'] ?? '');
$legajo = (int) $_SESSION['legajo'];

if (strlen($motivo) < 5) {
    header('Location: ../misConsultasDoc.php?msg=' . urlencode('Indicá un motivo de al menos 5 caracteres para cancelar.'));
    exit();
}

require app_path('config/db.php');
$baja = $conexion->prepare('UPDATE consultas SET estado = 2, motivo = ? WHERE id = ? AND id_profesor = ? AND estado <> 2');
$baja->bind_param('sii', $motivo, $id, $legajo);
$baja->execute() or app_die($conexion);

if ($conexion->affected_rows > 0) {
    app_notificar_inscriptos($conexion, $id, 'Consulta cancelada', "La consulta fue cancelada. Motivo: {$motivo}");
    $aviso = 'La consulta fue cancelada.' . app_aviso_mail();
} else {
    $aviso = 'No se pudo cancelar la consulta.';
}
mysqli_close($conexion);
header('Location: ../misConsultasDoc.php?msg=' . urlencode($aviso));
exit();
