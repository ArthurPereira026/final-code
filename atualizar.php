<?php
require 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listar.php');
    exit;
}

$id = $_POST['id'] ?? '';
$solicitante = trim($_POST['solicitante'] ?? '');
$setor = trim($_POST['setor'] ?? '');
$titulo = trim($_POST['titulo'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$prioridade = $_POST['prioridade'] ?? '';
$status = $_POST['status'] ?? '';
$data_abertura = $_POST['data_abertura'] ?? '';

if ($solicitante === '' || $setor === '' || $titulo === '' || $descricao === '' || $data_abertura === ''
    || !in_array($prioridade, ['baixa', 'media', 'alta'])
    || !in_array($status, ['aberto', 'em andamento', 'concluido'])) {
    header('Location: editar.php?msg=erro&id=' . urlencode($id));
    exit;
}

$sql = "UPDATE chamados
        SET solicitante = ?, setor = ?, titulo = ?, descricao = ?, prioridade = ?, status = ?, data_abertura = ?
        WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$solicitante, $setor, $titulo, $descricao, $prioridade, $status, $data_abertura, $id]);

header('Location: listar.php');
exit;