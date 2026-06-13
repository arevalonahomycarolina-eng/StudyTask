<?php

    include("conexion.php");

    if(isset($_POST['id'])){

        $id=$_POST['id'];
        $titulo=$_POST['titulo'];
        $materia=$_POST['materia'];
        $descripcion=$_POST['descripcion'];
        $fecha=$_POST['fecha_entrega'];
        $prioridad=$_POST['prioridad'];

        $sql="UPDATE tareas
        SET
        titulo=?,
        materia=?,
        descripcion=?,
        fecha_entrega=?,
        prioridad=?
        WHERE id=?";

        $stmt=$conn->prepare($sql);

        $stmt->bind_param(
            "sssssi",
            $titulo,
            $materia,
            $descripcion,
            $fecha,
            $prioridad,
            $id
        );

        if($stmt->execute()){
         header("Location:index.php");
        }else{
            echo "Error al actualizar.";
        }

    }

?>