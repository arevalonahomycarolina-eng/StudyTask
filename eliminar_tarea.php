<?php

include("conexion.php");

if(isset($_GET['id'])){

    $id=$_GET['id'];

    $sql="DELETE FROM tareas WHERE id=?";

    $stmt=$conn->prepare($sql);

    $stmt->bind_param("i",$id);

    if($stmt->execute()){
        header("Location:index.php");
    }else{
        echo "No fue posible eliminar.";
    }

}

?>