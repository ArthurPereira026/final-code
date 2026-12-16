<?php
require 'conexao.php';

$stmt = $pdo->prepare("SELECT * FROM chamados ORDER BY id DESC");
$stmt->execute();
$chamados = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamados - CODEARENA</title>
    <link rel="stylesheet" href="style.css?v=2">
    <script src="script.js" defer></script>
</head>
<body>
    <h1>Chamados cadastrados</h1>

    <a href="index.php" class="botao">Novo chamado</a>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Solicitante</th>
                <th>Setor</th>
                <th>Título</th>
                <th>Descrição</th>
                <th>Prioridade</th>
                <th>Status</th>
                <th>Data</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
    <?php foreach ($chamados as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['solicitante']) ?></td>
            <td><?= htmlspecialchars($c['setor']) ?></td>
            <td><?= htmlspecialchars($c['titulo']) ?></td>
            <td><?= htmlspecialchars($c['descricao']) ?></td>
            <td class="<?= htmlspecialchars($c['prioridade']) ?>"><?= htmlspecialchars($c['prioridade']) ?></td>
            <td><?= htmlspecialchars($c['status']) ?></td>
            <td><?= date('d/m/Y', strtotime($c['data_abertura'])) ?></td>
            <td>
                <div class="acoes">
                    <a href="editar.php?id=<?= $c['id'] ?>" class="botao">Editar</a>

                    <form action="excluir.php" method="post"
                          onsubmit="return confirm('Tem certeza que quer excluir esse chamado?')">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button type="submit">Excluir</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>
    </table>

    <?php if (count($chamados) === 0): ?>
        <p>Nenhum chamado cadastrado.</p>
    <?php endif; ?>
</body>
</html>