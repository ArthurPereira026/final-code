<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$solicitante = trim($_POST['solicitante'] ?? '');
$setor = trim($_POST['setor'] ?? '');
$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$prioridade = $_POST['prioridade'] ?? '';
$data_abertura = $_POST['data_abertura'] ?? '';

if ($solicitante === '' || $setor === '' || $titulo === '' || $descricao === ''
    || $data_abertura === '' || !in_array($prioridade, ['baixa', 'media', 'alta'])) {
    header('Location: index.php?msg=erro');
    exit;
}

$sql = "INSERT INTO chamados (solicitante, setor, titulo, descricao, prioridade, status, data_abertura)
        VALUES (?, ?, ?, ?, ?, 'aberto', ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$solicitante, $setor, $titulo, $descricao, $prioridade, $data_abertura]);

header('Location: index.php?msg=cadastrado');
exit;