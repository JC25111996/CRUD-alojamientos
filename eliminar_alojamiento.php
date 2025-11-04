<?php
session_start();
require 'config.php';
$usuario_id = $_SESSION['usuario_id'];
$alojamiento_id = $_POST['alojamiento_id'];

$stmt = $pdo->prepare("DELETE FROM usuario_alojamiento WHERE usuario_id = ? AND alojamiento_id = ?");
$stmt->execute([$usuario_id, $alojamiento_id]);

header("Location: cuenta.php");
?>