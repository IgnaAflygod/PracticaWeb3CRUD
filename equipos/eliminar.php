<?php
include("../config/db.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM equipos_laboratorio WHERE id='$id'";
    $conn->query($sql);

    header("Location: index.php");
}
?>