<?php
require 'conexao.php';

$listaPrioridades = ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'];
$listaStatus = ['aberto' => 'Aberto', 'em andamento' => 'Em andamento', 'concluido' => 'Concluído'];

// o que veio da pesquisa e dos filtros (pela URL)
$busca = trim($_GET['busca'] ?? '');
$prioridade = $_GET['prioridade'] ?? '';
$status = $_GET['status'] ?? '';

// monta o SELECT só com os filtros que foram usados
$sql = "SELECT * FROM chamados WHERE 1=1";
$valores = [];

// a pesquisa por nome é feita no JavaScript (no fim do arquivo), enquanto digita

if ($prioridade !== '') {
    $sql .= " AND prioridade = ?";
    $valores[] = $prioridade;
}

if ($status !== '') {
    $sql .= " AND status = ?";
    $valores[] = $status;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($valores);
$chamados = $stmt->fetchAll(PDO::FETCH_ASSOC);

// indicadores: conta quantos chamados tem em cada status
$stmt = $pdo->prepare("SELECT status, COUNT(*) FROM chamados GROUP BY status");
$stmt->execute();
$totais = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chamados - CODEARENA</title>
    <link rel="stylesheet" href="style.css?v=2">
    <link rel="stylesheet" href="bonus.css">
    <script src="script.js" defer></script>
</head>
<body>
    <h1>Chamados cadastrados</h1>

    <div class="indicadores">
        <div>Abertos <strong><?= $totais['aberto'] ?? 0 ?></strong></div>
        <div>Em andamento <strong><?= $totais['em andamento'] ?? 0 ?></strong></div>
        <div>Concluídos <strong><?= $totais['concluido'] ?? 0 ?></strong></div>
    </div>

    <a href="index.php" class="botao">Novo chamado</a>

    <form method="get" class="filtros">
        <input type="search" name="busca" placeholder="Nome do solicitante"
               value="<?= htmlspecialchars($busca) ?>">

        <select name="prioridade" onchange="this.form.submit()">
            <option value="">Todas as prioridades</option>
            <?php foreach ($listaPrioridades as $valor => $nome): ?>
                <option value="<?= $valor ?>" <?= $prioridade === $valor ? 'selected' : '' ?>><?= $nome ?></option>
            <?php endforeach; ?>
        </select>

        <select name="status" onchange="this.form.submit()">
            <option value="">Todos os status</option>
            <?php foreach ($listaStatus as $valor => $nome): ?>
                <option value="<?= $valor ?>" <?= $status === $valor ? 'selected' : '' ?>><?= $nome ?></option>
            <?php endforeach; ?>
        </select>

        <a href="listar.php" class="botao cinza">Limpar</a>
    </form>

    <table>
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
                <td class="<?= htmlspecialchars($c['prioridade']) ?>"><?= htmlspecialchars($listaPrioridades[$c['prioridade']] ?? $c['prioridade']) ?></td>
                <td><?= htmlspecialchars($listaStatus[$c['status']] ?? $c['status']) ?></td>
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

    <p id="vazio"></p>

    <script>
        const campoBusca = document.querySelector('input[name="busca"]');
        const linhas = document.querySelectorAll('tbody tr');
        const vazio = document.getElementById('vazio');

        // tira acento e maiúscula, pra "joao" achar "João"
        function limpar(texto) {
            return texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
        }

        function pesquisar() {
            const digitado = campoBusca.value.trim();
            let achou = 0;

            linhas.forEach(function (linha) {
                // cells[1] é a coluna Solicitante
                const bate = limpar(linha.cells[1].textContent).includes(limpar(digitado));
                linha.style.display = bate ? '' : 'none';
                if (bate) achou++;
            });

            if (achou > 0) {
                vazio.textContent = '';
            } else if (digitado !== '') {
                vazio.textContent = 'Não há nenhum chamado "' + digitado + '"';
            } else {
                vazio.textContent = 'Não há nenhum chamado.';
            }
        }

        campoBusca.addEventListener('input', pesquisar);
        pesquisar();
    </script>
</body>
</html>