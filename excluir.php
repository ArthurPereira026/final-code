<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listar.php');
    exit;
}

$id = $_POST['id'] ?? '';

$stmt = $pdo->prepare("DELETE FROM chamados WHERE id = ?");
$stmt->execute([$id]);

header('Location: listar.php');
exit;