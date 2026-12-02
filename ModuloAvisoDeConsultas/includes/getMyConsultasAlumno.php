<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/paginacion.php';
require_app('includes/restringidoAlumno.php');

require app_path('config/db.php');

$legajoAlu = (int) $_SESSION['legajo'];
$filtro = 'ac.legajo_alumno = ? and ac.cancelada = 0 and c.estado = 1 and c.fecha_hora > curdate()';
$Cant_por_Pag = 10;
$cuentaStmt = $conexion->prepare("SELECT ac.id_consulta FROM alumno_consulta AS ac JOIN consultas AS c ON c.id = ac.id_consulta WHERE $filtro");
$cuentaStmt->bind_param('i', $legajoAlu);
$cuentaStmt->execute() or app_die($conexion);
$cuenta = $cuentaStmt->get_result();
$total_registros = mysqli_num_rows($cuenta);
list($inicio, $pagina, $total_paginas) = paginar($total_registros, $Cant_por_Pag, 'pagina');

echo '<div class="table-responsive"><table class="table table-striped"><thead><tr><th></th><th></th><th>Consulta</th><th>Horario</th></tr></thead><tbody>';

$lista = $conexion->prepare("SELECT * FROM alumno_consulta AS ac
                    JOIN consultas AS c ON c.id = ac.id_consulta
                    WHERE $filtro
                    ORDER BY c.fecha_hora
                    LIMIT ?, ?");
$lista->bind_param('iii', $legajoAlu, $inicio, $Cant_por_Pag);
$lista->execute() or app_die($conexion);
$resultado = $lista->get_result();

if ($resultado->num_rows > 0) {
    while($row = $resultado->fetch_assoc()) {

        $formatoInput = 'Y-m-d H:i:s';
        $fechaHora = DateTime::createFromFormat($formatoInput, $row["fecha_hora"]);
        $hora = $fechaHora -> format('H:i');
        $fecha = $fechaHora -> format('d-m-Y');

        $legProf = (int) $row["id_profesor"];
        $consulta3 = $conexion->prepare('SELECT nombre, apellido FROM profesores WHERE legajo = ?');
        $consulta3->bind_param('i', $legProf);
        $consulta3->execute() or app_die($conexion);
        $resultado3 = $consulta3->get_result();
        while($row3 = $resultado3->fetch_assoc()) {
            
            $idMateria = (int) $row["id_materia"];
            $consulta4 = $conexion->prepare('SELECT nombre_materia FROM materias WHERE id = ?');
            $consulta4->bind_param('i', $idMateria);
            $consulta4->execute() or app_die($conexion);
            $resultado4 = $consulta4->get_result();
            while($row4 = $resultado4->fetch_assoc()) {
                echo "
                    <tr>
                        <th scope='row'></th>
                        <td>
                            <form action='./acciones/cancelarInscripcion.php' method='post'>
                                <input type='hidden' name='id' value='" . $row["id_consulta"] . "'/><br>
                                <input type='hidden' name='legAlumno' value='" . $legajoAlu . "'/><br>
                                <input type='submit' value='Cancelar' />
                            </form>
                        </td>
                        <td><p><b>Nombre Materia: " . $row4["nombre_materia"]. "</b> <p>Profesor: " . $row3["nombre"], ' ', $row3["apellido"]. "</p><p>Cupos Disponibles: " . $row["cupo"] . "</p>Día de consulta: " . $fecha . "</b></td>
                        <td><b>" . $hora . "</b></td>
                    </tr>
                ";
            }
        }
    }
}
else {
    echo "
        <tr>
            <th scope='row'></th>
            <td></td>
            <td><b>No tiene consultas</b></td>
            <td></td>
        </tr>
    ";
}

echo '</tbody></table></div>';
enlaces_paginacion($pagina, $total_paginas, 'pagina');
