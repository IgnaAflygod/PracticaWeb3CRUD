<?php
include("../config/db.php");
include("../includes/header.php");

// INSERT DESDE MODAL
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

// LISTADO
$sql = "SELECT * FROM eventos_academicos";
$result = $conn->query($sql);
?>

<h2>Eventos Académicos</h2>

<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalCrear">
    Añadir Nuevo
</button>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Fecha</th>
        <th>Modalidad</th>
        <th>Cupo</th>
        <th>Acciones</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row["id"] ?></td>
        <td><?= $row["titulo_evento"] ?></td>
        <td><?= $row["fecha_evento"] ?></td>
        <td><?= $row["modalidad"] ?></td>
        <td><?= $row["cupo_maximo"] ?></td>
        <td>
            <a href="leer.php?id=<?= $row["id"] ?>" class="btn btn-info btn-sm">Ver</a>
            <a href="editar.php?id=<?= $row["id"] ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="eliminar.php?id=<?= $row["id"] ?>" class="btn btn-danger btn-sm"
            onclick="return confirm('¿Seguro que deseas eliminar?')">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<!-- MODAL -->
<div class="modal fade" id="modalCrear" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Crear Evento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

            <label>Título:</label>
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