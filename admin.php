<?php
session_start();
require 'config.php';
if ($_SESSION['tipo'] !== 'admin') header("Location: index.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $imagen = $_FILES['imagen']['name'];

    move_uploaded_file($_FILES['imagen']['tmp_name'], "assets/img/".$imagen);

    $stmt = $pdo->prepare("INSERT INTO alojamientos (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $imagen]);

    echo "Alojamiento agregado correctamente!";
}
?>

<h1>Agregar Alojamiento</h1>
<form method="post" enctype="multipart/form-data">
    Nombre: <input type="text" name="nombre" required><br>
    Descripción: <textarea name="descripcion" required></textarea><br>
    Precio: <input type="number" step="0.01" name="precio" required><br>
    Imagen: <input type="file" name="imagen" required><br>
    <button type="submit">Agregar</button>
</form>