<?php
require 'config.php';

$stmt = $pdo->query("SELECT * FROM alojamientos");
$alojamientos = $stmt->fetchAll();
?>

<h1>Alojamientos Disponibles</h1>
<?php foreach ($alojamientos as $a): ?>
    <div>
        <h3><?= $a['nombre'] ?></h3>
        <p><?= $a['descripcion'] ?></p>
        <p>Precio: $<?= $a['precio'] ?></p>
        <img src="assets/img/<?= $a['imagen'] ?>" width="200">
    </div>
<?php endforeach; ?>