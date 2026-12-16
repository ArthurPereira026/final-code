<?php
require 'conexao.php';

$id = $_GET['id'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM chamados WHERE id = ?");
$stmt->execute([$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$c) {
    header('Location: listar.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar chamado - CODEARENA</title>
    <link rel="stylesheet" href="style.css?v=2">
    <script src="script.js" defer></script>
</head>
<body>
    <h1>Editar chamado #<?= $c['id'] ?></h1>

    <?php if (($_GET['msg'] ?? '') === 'erro'): ?>
        <p style="color: red;">Preencha todos os campos.</p>
    <?php endif; ?>

    <form action="atualizar.php" method="post">
        <input type="hidden" name="id" value="<?= $c['id'] ?>">

        <label for="solicitante">Solicitante:</label>
        <input type="text" name="solicitante" id="solicitante" maxlength="100" required
               value="<?= htmlspecialchars($c['solicitante']) ?>">

        <label for="setor">Setor:</label>
        <input type="text" name="setor" id="setor" maxlength="100" required
               value="<?= htmlspecialchars($c['setor']) ?>">

        <label for="titulo">Título:</label>
        <input type="text" name="titulo" id="titulo" maxlength="150" required
               value="<?= htmlspecialchars($c['titulo']) ?>">

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="4" required><?= htmlspecialchars($c['descricao']) ?></textarea>

        <label for="prioridade">Prioridade:</label>
        <select name="prioridade" id="prioridade">
            <option value="baixa" <?= $c['prioridade'] === 'baixa' ? 'selected' : '' ?>>Baixa</option>
            <option value="media" <?= $c['prioridade'] === 'media' ? 'selected' : '' ?>>Média</option>
            <option value="alta" <?= $c['prioridade'] === 'alta' ? 'selected' : '' ?>>Alta</option>
        </select>

        <label for="status">Status:</label>
        <select name="status" id="status">
            <option value="aberto" <?= $c['status'] === 'aberto' ? 'selected' : '' ?>>Aberto</option>
            <option value="em andamento" <?= $c['status'] === 'em andamento' ? 'selected' : '' ?>>Em andamento</option>
            <option value="concluido" <?= $c['status'] === 'concluido' ? 'selected' : '' ?>>Concluído</option>
        </select>

        <label for="data_abertura">Data de abertura:</label>
        <input type="date" name="data_abertura" id="data_abertura" required
               value="<?= $c['data_abertura'] ?>">

        <button type="submit">Salvar alterações</button>
    </form>

    <a href="listar.php" class="botao cinza">Cancelar</a>
</body>
</html>