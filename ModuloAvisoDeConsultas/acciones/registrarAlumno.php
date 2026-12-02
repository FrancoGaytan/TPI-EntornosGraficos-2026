<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_app('includes/restringidoAdmin.php');
$nombreAlumno=$_POST['nombreAlumno'];
$apellidoAlumno=$_POST['apellidoAlumno'];
$legajoAlumno=(int) $_POST['legajoAlumno'];
$emailAlumno=$_POST['emailAlumno'];

require app_path('config/db.php');

$porLegajo = $conexion->prepare('SELECT COUNT(legajo) AS cantidad FROM alumnos WHERE legajo = ?');
$porLegajo->bind_param('i', $legajoAlumno);
$porLegajo->execute() or app_die($conexion);
$cantAlumnosLegajo = $porLegajo->get_result()->fetch_assoc();

$porEmail = $conexion->prepare('SELECT COUNT(legajo) AS cantidad FROM alumnos WHERE email = ?');
$porEmail->bind_param('s', $emailAlumno);
$porEmail->execute() or app_die($conexion);
$cantAlumnosEmail = $porEmail->get_result()->fetch_assoc();

if ($cantAlumnosLegajo ['cantidad']!=0){
      header("Location: ../panelAdminAlumnos.php?alert=".urlencode("Ya existe un alumno con legajo $legajoAlumno"));
}
else {
      if ($cantAlumnosEmail ['cantidad']!=0) {
            header("Location: ../panelAdminAlumnos.php?alert=".urlencode("Ya existe un alumno con ese email"));
      }
      else {
            $alta = $conexion->prepare('INSERT INTO alumnos (legajo, nombre, apellido, email) VALUES (?, ?, ?, ?)');
            $alta->bind_param('isss', $legajoAlumno, $nombreAlumno, $apellidoAlumno, $emailAlumno);
            $alta->execute() or app_die($conexion);
            header("Location: ../panelAdminAlumnos.php?msg=".urlencode("El alumno $nombreAlumno $apellidoAlumno fue agregado correctamente"));
      }
}

mysqli_close($conexion);
exit();

?>
