<?php
include("../config/db.php");
include("../includes/header.php");

if(isset($_POST['crear'])){

    $numero_serie = $_POST['numero_serie'] ?? '';
    $nombre_equipo = $_POST['nombre_equipo'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $fecha_adquisicion = $_POST['fecha_adquisicion'] ?? '';
    $estado_operativo = $_POST['estado_operativo'] ?? '';

    $sql = "INSERT INTO equipos_laboratorio 
    (numero_serie, nombre_equipo, tipo, fecha_adquisicion, estado_operativo)
    VALUES ('$numero_serie','$nombre_equipo','$tipo','$fecha_adquisicion','$estado_operativo')";

    $conn->query($sql);

    header("Location: index.php");
}
?>

<h2>Crear Equipo</h2>

<form method="POST">
    <label>Numero Serie:</label>
    <input type="text" name="numero_serie" class="form-control"><br>

    <label>Nombre Equipo:</label>
    <input type="text" name="nombre_equipo" class="form-control"><br>

    <label>Tipo:</label>
    <select name="tipo" class="form-control">
        <option value="Computadora">Computadora</option>
        <option value="Proyector">Proyector</option>
        <option value="Servidor">Servidor</option>
        <option value="Redes">Redes</option>
    </select><br>

    <label>Fecha Adquisición:</label>
    <input type="date" name="fecha_adquisicion" class="form-control"><br>

    <label>Estado:</label>
    <select name="estado_operativo" class="form-control">
        <option value="1">Activo</option>
        <option value="0">En Reparación</option>
    </select><br>

    <button type="submit" name="crear" class="btn btn-primary">Crear</button>
</form>

<?php include("../includes/footer.php"); ?>