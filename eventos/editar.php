<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM eventos_academicos WHERE id='$id'";
    $resultado = $conn->query($sql);
    $evento = $resultado->fetch_assoc();
}

if(isset($_POST['actualizar'])){

    $id = $_POST['id'];
    $titulo_evento = $_POST['titulo_evento'];
    $descripcion = $_POST['descripcion'];
    $fecha_evento = $_POST['fecha_evento'];
    $modalidad = $_POST['modalidad'];
    $cupo_maximo = $_POST['cupo_maximo'];

    $sql = "UPDATE eventos_academicos SET
    titulo_evento='$titulo_evento',
    descripcion='$descripcion',
    fecha_evento='$fecha_evento',
    modalidad='$modalidad',
    cupo_maximo='$cupo_maximo'
    WHERE id=$id";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Editar Evento</h2>

<form method="POST">

    <input type="hidden" name="id" value="<?php echo $evento['id']; ?>">

    <label>Título:</label>
    <input type="text" name="titulo_evento" class="form-control"
    value="<?php echo $evento['titulo_evento']; ?>"><br>

    <label>Descripción:</label>
    <textarea name="descripcion" class="form-control"><?php echo $evento['descripcion']; ?></textarea><br>

    <label>Fecha:</label>
    <input type="datetime-local" name="fecha_evento" class="form-control"
    value="<?php echo date('Y-m-d\TH:i', strtotime($evento['fecha_evento'])); ?>"><br>

    <label>Modalidad:</label>
    <select name="modalidad" class="form-control">
        <option value="Presencial" <?php echo ($evento['modalidad']=='Presencial')?'selected':''; ?>>Presencial</option>
        <option value="Virtual" <?php echo ($evento['modalidad']=='Virtual')?'selected':''; ?>>Virtual</option>
        <option value="Híbrido" <?php echo ($evento['modalidad']=='Híbrido')?'selected':''; ?>>Híbrido</option>
    </select><br>

    <label>Cupo Máximo:</label>
    <input type="number" name="cupo_maximo" class="form-control"
    value="<?php echo $evento['cupo_maximo']; ?>"><br>

    <button type="submit" name="actualizar" class="btn btn-warning">Actualizar</button>
</form>

<?php include("../includes/footer.php"); ?>