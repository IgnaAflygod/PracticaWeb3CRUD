<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM eventos_academicos WHERE id='$id'";
    $resultado = $conn->query($sql);
    $evento = $resultado->fetch_assoc();
}
?>

<h2>Detalle del Evento</h2>

<p><strong>Título:</strong> <?php echo $evento['titulo_evento']; ?></p>
<p><strong>Descripción:</strong> <?php echo $evento['descripcion']; ?></p>
<p><strong>Fecha:</strong> <?php echo $evento['fecha_evento']; ?></p>
<p><strong>Modalidad:</strong> <?php echo $evento['modalidad']; ?></p>
<p><strong>Cupo:</strong> <?php echo $evento['cupo_maximo']; ?></p>

<a href="index.php" class="btn btn-secondary">Volver</a>

<?php include("../includes/footer.php"); ?>