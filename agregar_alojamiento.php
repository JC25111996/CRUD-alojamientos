<?php
session_start();
require 'config.php';
$usuario_id = $_SESSION['usuario_id'];
$alojamiento_id = $_POST['alojamiento_id'];

$stmt = $pdo->prepare("INSERT INTO usuario_alojamiento (usuario_id, alojamiento_id) VALUES (?, ?)");
$stmt->execute([$usuario_id, $alojamiento_id]);

header("Location: cuenta.php");
?>