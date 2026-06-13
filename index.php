<?php
include("conexion.php");

// Obtener todas las tareas
$sql = "SELECT * FROM tareas ORDER BY fecha_entrega ASC";
$resultado = $conn->query($sql);

// Estadísticas
$pendientes = $conn->query("SELECT COUNT(*) AS total FROM tareas WHERE estado='Pendiente'")->fetch_assoc()['total'];

$completadas = $conn->query("SELECT COUNT(*) AS total FROM tareas WHERE estado='Completada'")->fetch_assoc()['total'];

$proximas = $conn->query("SELECT COUNT(*) AS total FROM tareas WHERE estado='Pendiente' AND fecha_entrega>=CURDATE()")->fetch_assoc()['total'];

$atrasadas = $conn->query("SELECT COUNT(*) AS total FROM tareas WHERE estado='Pendiente' AND fecha_entrega<CURDATE()")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyTask</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <!-- ================= SIDEBAR ================= -->

    <div class="sidebar">

        <h2>📘 StudyTask</h2>

        <ul>

            <li class="activo">
                <i class="fa-solid fa-house"></i>
                Inicio
            </li>

            <li>
                <i class="fa-solid fa-list-check"></i>
                Mis tareas
            </li>

            <li>
                <i class="fa-solid fa-calendar-days"></i>
                Calendario
            </li>

            <li>
                <i class="fa-solid fa-check-circle"></i>
                Completadas
            </li>

            <li>
                <i class="fa-solid fa-chart-column"></i>
                Estadísticas
            </li>

            <li>
                <i class="fa-solid fa-gear"></i>
                Configuración
            </li>

        </ul>

    </div>

    <!-- ================= CONTENIDO ================= -->

    <div class="contenido">

        <header>

            <div>

                <h1>Panel Principal</h1>

                <p>Organiza todas tus tareas escolares.</p>

            </div>

            <button id="btnNueva">

                <i class="fa-solid fa-plus"></i>

                Nueva tarea

            </button>

        </header>

        <!-- ================= CARDS ================= -->

        <div class="cards">

            <div class="card">

                <h3><?php echo $pendientes; ?></h3>

                <p>Tareas pendientes</p>

            </div>

            <div class="card">

                <h3><?php echo $completadas; ?></h3>

                <p>Completadas</p>

            </div>

            <div class="card">

                <h3><?php echo $proximas; ?></h3>

                <p>Próximas entregas</p>

            </div>

            <div class="card">

                <h3><?php echo $atrasadas; ?></h3>

                <p>Tareas atrasadas</p>

            </div>

        </div>

        <h2 style="margin-bottom:20px;">Lista de tareas</h2>

        <table>

            <thead>

                <tr>

                    <th>Título</th>
                    <th>Materia</th>
                    <th>Fecha</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php

                    if($resultado->num_rows > 0){

                    while($fila = $resultado->fetch_assoc()){

                ?>

                <tr>

                    <td><?php echo htmlspecialchars($fila['titulo']); ?></td>

                    <td><?php echo htmlspecialchars($fila['materia']); ?></td>

                    <td><?php echo $fila['fecha_entrega']; ?></td>

                    <td>

                        <?php

                            if($fila['prioridad']=="Alta"){

                                echo "<span class='alta'>Alta</span>";

                            }elseif($fila['prioridad']=="Media"){

                                echo "<span class='media'>Media</span>";

                            }else{

                                echo "<span class='baja'>Baja</span>";

                            }

                        ?>

                    </td>

                    <td>

                        <?php

                            if($fila['estado']=="Pendiente"){

                                echo "<span class='estado pendiente'>Pendiente</span>";

                            }else{

                                echo "<span class='estado completada'>Completada</span>";

                            }

                        ?>

                    </td>

                    <td>

                        <a
                        href="editar_tarea.php?id=<?php echo $fila['id'];?>"
                        class="editar">

                            <i class="fa-solid fa-pen"></i>

                        </a>

                        <?php if($fila['estado']=="Pendiente"){ ?>

                        <a
                        href="completar_tarea.php?id=<?php echo $fila['id'];?>"
                        class="completar">

                         <i class="fa-solid fa-check"></i>

                        </a>

                        <?php } ?>

                        <a
                        href="eliminar_tarea.php?id=<?php echo $fila['id'];?>"
                        class="eliminar"
                        onclick="return confirm('¿Está seguro de eliminar esta tarea?')">

                         <i class="fa-solid fa-trash"></i>

                        </a>

                    </td>

                </tr>

                <?php

                    }

                }else{

                ?>

                <tr>

                    <td colspan="6">

                     No hay tareas registradas.

                    </td>

                </tr>

                <?php

                }

                ?>

            </tbody>

        </table>

    </div>

    <!-- ================= MODAL ================= -->

    <div class="modal" id="modal">

        <div class="contenidoModal">

            <h2>Agregar nueva tarea</h2>

            <form action="guardar_tarea.php" method="POST">

                <label>Título</label>

                    <input
                    type="text"
                    name="titulo"
                    placeholder="Ejemplo: Investigación de Biología"
                    required>

                <label>Materia</label>

                <select name="materia">

                    <option value="Matemática">Matemática</option>

                    <option value="Ciencias">Ciencias</option>

                    <option value="Lenguaje">Lenguaje</option>

                    <option value="Historia">Historia</option>

                    <option value="Inglés">Inglés</option>

                    <option value="Informática">Informática</option>

                </select>

                <label>Descripción</label>

                    <textarea
                    name="descripcion"
                    placeholder="Escribe una descripción de la tarea..."></textarea>

                    <label>Fecha de entrega</label>

                <input
                type="date"
                name="fecha_entrega"
                required>

                <label>Prioridad</label>

                <select name="prioridad">

                    <option value="Alta">Alta</option>

                    <option value="Media">Media</option>

                    <option value="Baja">Baja</option>

                </select>

                <div class="botones">

                    <button
                        type="button"
                        id="cerrar">

                        Cancelar

                    </button>

                    <button
                        type="submit">

                        Guardar tarea

                    </button>

                </div>

            </form>

        </div>

    </div>

    <script src="js/app.js"></script>

</body>
</html>