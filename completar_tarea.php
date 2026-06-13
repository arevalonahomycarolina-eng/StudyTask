<?php

    include("conexion.php");

    if(isset($_GET['id'])){

        $id = $_GET['id'];

        $sql = "UPDATE tareas
                SET estado='Completada'
                WHERE id=?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("i",$id);

        if($stmt->execute()){
            header("Location:index.php");
        }else{
            echo "Error al completar la tarea.";
        }

    }

?>