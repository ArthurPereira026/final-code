<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suporte CODEARENA</title>
    <link rel="stylesheet" href="style.css?v=2">
    <script src="script.js" defer></script>
</head>

<body>
    <h1>Suporte CODEARENA</h1>

    <?php if (($_GET['msg'] ?? '') === 'cadastrado'): ?>
        <p style="color: green;">Chamado cadastrado com sucesso!</p>
    <?php elseif (($_GET['msg'] ?? '') === 'erro'): ?>
        <p style="color: red;">Preencha todos os campos.</p>
    <?php endif; ?>



    <form action="salvar.php" method="post" id="formChamado">
        <label for="solicitante">Solicitante:</label>
        <input type="text" name="solicitante" id="solicitante" maxlength="100" required>

        <label for="setor">Setor:</label>
        <input type="text" name="setor" id="setor" maxlength="100" required>

        <label for="titulo">Título:</label>
        <input type="text" name="titulo" id="titulo" maxlength="150" required>

        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="4" required></textarea>

        <label for="prioridade">Prioridade:</label>
        <select name="prioridade" id="prioridade">
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>

        <label for="data_abertura">Data de abertura:</label>
        <input type="date" name="data_abertura" id="data_abertura" required>

        <button type="submit">Cadastrar chamado</button>
    </form>
    <a href="listar.php" class="botao">Ver chamados</a>
</body>

</html>