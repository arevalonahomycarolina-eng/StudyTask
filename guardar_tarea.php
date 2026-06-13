<?php

include("conexion.php");

if(isset($_POST['titulo'])){

    $titulo = $_POST['titulo'];
    $materia = $_POST['materia'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha_entrega'];
    $prioridad = $_POST['prioridad'];

    $sql = "INSERT INTO tareas
    (titulo,materia,descripcion,fecha_entrega,prioridad)
    VALUES
    (?,?,?,?,?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssss",
        $titulo,
        $materia,
        $descripcion,
        $fecha,
        $prioridad
    );

    if($stmt->execute()){
        header("Location:index.php");
    }else{
        echo "Error al guardar.";
    }

}

?>