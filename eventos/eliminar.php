<?php
include("../config/db.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "DELETE FROM eventos_academicos WHERE id='$id'";
    $conn->query($sql);

    header("Location: index.php");
}
?>