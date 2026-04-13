<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM equipos_laboratorio WHERE id = '$id'";
    $resultado = $conn->query($sql);
    $equipo = $resultado->fetch_assoc();
}

if(isset($_POST['actualizar'])){

    $id = $_POST['id'];
    $numero_serie = $_POST['numero_serie'];
    $nombre_equipo = $_POST['nombre_equipo'];
    $tipo = $_POST['tipo'];
    $fecha_adquisicion = $_POST['fecha_adquisicion'];
    $estado_operativo = $_POST['estado_operativo'];

    $sql = "UPDATE equipos_laboratorio SET 
    numero_serie='$numero_serie',
    nombre_equipo='$nombre_equipo',
    tipo='$tipo',
    fecha_adquisicion='$fecha_adquisicion',
    estado_operativo='$estado_operativo'
    WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Editar Equipo</h2>

<form method="POST">

    <input type="hidden" name="id" value="<?php echo $equipo['id']; ?>">

    <label>Numero Serie:</label>
    <input type="text" name="numero_serie" class="form-control"
    value="<?php echo $equipo['numero_serie']; ?>"><br>

    <label>Nombre Equipo:</label>
    <input type="text" name="nombre_equipo" class="form-control"
    value="<?php echo $equipo['nombre_equipo']; ?>"><br>

    <label>Tipo:</label>
    <select name="tipo" class="form-control">
        <option value="Computadora" <?php echo ($equipo['tipo']=='Computadora')?'selected':''; ?>>Computadora</option>
        <option value="Proyector" <?php echo ($equipo['tipo']=='Proyector')?'selected':''; ?>>Proyector</option>
        <option value="Servidor" <?php echo ($equipo['tipo']=='Servidor')?'selected':''; ?>>Servidor</option>
        <option value="Redes" <?php echo ($equipo['tipo']=='Redes')?'selected':''; ?>>Redes</option>
    </select><br>

    <label>Fecha Adquisición:</label>
    <input type="date" name="fecha_adquisicion" class="form-control"
    value="<?php echo $equipo['fecha_adquisicion']; ?>"><br>

    <label>Estado:</label>
    <select name="estado_operativo" class="form-control">
        <option value="1" <?php echo ($equipo['estado_operativo']==1)?'selected':''; ?>>Activo</option>
        <option value="0" <?php echo ($equipo['estado_operativo']==0)?'selected':''; ?>>En Reparación</option>
    </select><br>

    <button type="submit" name="actualizar" class="btn btn-warning">Actualizar</button>
</form>

<?php include("../includes/footer.php"); ?>