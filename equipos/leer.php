<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM equipos_laboratorio WHERE id='$id'";
    $resultado = $conn->query($sql);
    $equipo = $resultado->fetch_assoc();
}
?>

<h2>Detalle del Equipo</h2>

<p><strong>Serie:</strong> <?php echo $equipo['numero_serie']; ?></p>
<p><strong>Nombre:</strong> <?php echo $equipo['nombre_equipo']; ?></p>
<p><strong>Tipo:</strong> <?php echo $equipo['tipo']; ?></p>
<p><strong>Fecha:</strong> <?php echo $equipo['fecha_adquisicion']; ?></p>
<p><strong>Estado:</strong> <?php echo ($equipo['estado_operativo']==1)?'Activo':'En Reparación'; ?></p>

<a href="index.php" class="btn btn-secondary">Volver</a>

<?php include("../includes/footer.php"); ?>