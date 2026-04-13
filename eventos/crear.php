<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_POST['crear'])){

    $titulo_evento = $_POST['titulo_evento'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $fecha_evento = $_POST['fecha_evento'] ?? '';
    $modalidad = $_POST['modalidad'] ?? '';
    $cupo_maximo = $_POST['cupo_maximo'] ?? '';

    $sql = "INSERT INTO eventos_academicos
    (titulo_evento, descripcion, fecha_evento, modalidad, cupo_maximo)
    VALUES ('$titulo_evento','$descripcion','$fecha_evento','$modalidad','$cupo_maximo')";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Crear Evento Académico</h2>

<form method="POST">

    <label>Título del Evento:</label>
    <input type="text" name="titulo_evento" class="form-control" required><br>

    <label>Descripción:</label>
    <textarea name="descripcion" class="form-control"></textarea><br>

    <label>Fecha y Hora:</label>
    <input type="datetime-local" name="fecha_evento" class="form-control"><br>

    <label>Modalidad:</label>
    <select name="modalidad" class="form-control">
        <option value="Presencial">Presencial</option>
        <option value="Virtual">Virtual</option>
        <option value="Híbrido">Híbrido</option>
    </select><br>

    <label>Cupo Máximo:</label>
    <input type="number" name="cupo_maximo" class="form-control"><br>

    <button type="submit" name="crear" class="btn btn-primary">Crear</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>

</form>

<?php include("../includes/footer.php"); ?>