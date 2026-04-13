<?php
include("../config/db.php");
include("../includes/header.php");

// INSERT DESDE EL MODAL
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

// LISTADO
$sql = "SELECT * FROM equipos_laboratorio";
$result = $conn->query($sql);
?>

<h2>Equipos de Laboratorio</h2>

<!-- BOTÓN QUE ABRE EL MODAL -->
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCrear">
    Añadir Nuevo
</button>

<!-- TABLA -->
<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Serie</th>
        <th>Nombre</th>
        <th>Tipo</th>
        <th>Fecha</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row["id"] ?></td>
        <td><?= $row["numero_serie"] ?></td>
        <td><?= $row["nombre_equipo"] ?></td>
        <td><?= $row["tipo"] ?></td>
        <td><?= $row["fecha_adquisicion"] ?></td>
        <td><?= $row["estado_operativo"] ? "Activo" : "En Reparación" ?></td>
        <td>
            <a href="leer.php?id=<?= $row["id"] ?>" class="btn btn-info btn-sm">Ver</a>
            <a href="editar.php?id=<?= $row["id"] ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="eliminar.php?id=<?= $row["id"] ?>" class="btn btn-danger btn-sm">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<!-- MODAL CREAR -->
<div class="modal fade" id="modalCrear" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Crear Equipo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <label>Numero Serie:</label>
            <input type="text" name="numero_serie" class="form-control" required><br>

            <label>Nombre Equipo:</label>
            <input type="text" name="nombre_equipo" class="form-control" required><br>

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
            </select>

        </div>

        <div class="modal-footer">
          <button type="submit" name="crear" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        </div>

      </form>

    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>