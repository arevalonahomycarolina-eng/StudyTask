<?php

    include("conexion.php");

    if(!isset($_GET['id'])){
        header("Location:index.php");
        exit();
    }

    $id = $_GET['id'];

    $sql = "SELECT * FROM tareas WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if($resultado->num_rows == 0){
        header("Location:index.php");
        exit();
    }

    $tarea = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar tarea</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <div class="contenido">

        <h1>Editar tarea</h1>

        <form action="actualizar_tarea.php" method="POST">

            <input
            type="hidden"
            name="id"
            value="<?php echo $tarea['id'];?>">

            <label>Título</label>

            <input
            type="text"
            name="titulo"
            value="<?php echo $tarea['titulo'];?>"
            required>

            <label>Materia</label>

            <select name="materia">
                <?php

                    $materias=[
                    "Matemática",
                    "Ciencias",
                    "Lenguaje",
                    "Historia",
                    "Inglés",
                    "Informática"
                    ];

                    foreach($materias as $m){
                        $selected=($tarea['materia']==$m)?"selected":"";
                        echo "<option $selected>$m</option>";
                    }

                ?>
            </select>

            <label>Descripción</label>

            <textarea
            name="descripcion"><?php echo $tarea['descripcion'];?></textarea>

            <label>Fecha de entrega</label>

            <input
            type="date"
            name="fecha_entrega"
            value="<?php echo $tarea['fecha_entrega'];?>"
            required>

            <label>Prioridad</label>

            <select name="prioridad">
                <option <?php if($tarea['prioridad']=="Alta") echo "selected"; ?>>Alta</option>
                <option <?php if($tarea['prioridad']=="Media") echo "selected"; ?>>Media</option>
                <option <?php if($tarea['prioridad']=="Baja") echo "selected"; ?>>Baja</option>
            </select>

            <div class="botones">

                <a href="index.php" class="cancelar">
                    Cancelar
                </a>

                <button type="submit">
                    Actualizar tarea
                </button>

            </div>

        </form>

    </div>

</body>
</html>