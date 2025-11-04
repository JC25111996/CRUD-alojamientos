<?php
session_start();
require 'config.php';
if (!isset($_SESSION['usuario_id'])) header("Location: login.php");

$usuario_id = $_SESSION['usuario_id'];

// Obtener alojamientos seleccionados
$stmt = $pdo->prepare("SELECT a.* FROM alojamientos a
                       JOIN usuario_alojamiento ua ON a.id = ua.alojamiento_id
                       WHERE ua.usuario_id = ?");
$stmt->execute([$usuario_id]);
$alojamientos = $stmt->fetchAll();

// Obtener todos los alojamientos para agregar nuevos
$all = $pdo->query("SELECT * FROM alojamientos")->fetchAll();
?>

<h1>Tu cuenta</h1>
<h2>Alojamientos seleccionados</h2>
<?php foreach ($alojamientos as $a): ?>
    <div>
        <h3><?= $a['nombre'] ?></h3>
        <form method="post" action="eliminar_alojamiento.php">
            <input type="hidden" name="alojamiento_id" value="<?= $a['id'] ?>">
            <button type="submit">Eliminar</button>
        </form>
    </div>
<?php endforeach; ?>

<h2>Agregar alojamiento a tu cuenta</h2>
<?php foreach ($all as $a): ?>
    <div>
        <h3><?= $a['nombre'] ?></h3>
        <form method="post" action="agregar_alojamiento.php">
            <input type="hidden" name="alojamiento_id" value="<?= $a['id'] ?>">
            <button type="submit">Agregar</button>
        </form>
    </div>
<?php endforeach; ?>