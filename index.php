<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Achados e Perdidos</title>

    <link rel="stylesheet" href="style.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="app.js"></script>
</head>

<body>

    <h1>Achados e Perdidos</h1>

    <h2>Cadastro</h2>
    <p id="mensagem"></p>
    <form id="cadastro">
        <input type="hidden" name="id" id="id">
        <label>Nome do objeto:</label>
        <input type="text" name="nome" id="nome" required>
        <br><br>
        <label>Descrição:</label>
        <input type="text" name="descricao" id="descricao" required>
        <br><br>
        <label>Local encontrado:</label>
        <input type="text" name="local" id="local" required>
        <br><br>
        <label>Data encontrado:</label>
        <input type="date" name="data_encontrado"
        id="data_encontrado" required>
        <br><br>
        <label>Situação:</label>
        <select name="situacao" id="situacao">
            <option value="Aguardando devolução">
                Aguardando devolução
            </option>
            <option value="Devolvido">
                Devolvido
            </option>
        </select>
        <br><br>
        <button type="submit" id="botao">
            Cadastrar objeto
        </button>
    </form>
    <hr>
    
    <h2>Pesquisar objetos</h2>
    <form id="pesquisa">
        <input type="text" name="nome"
        placeholder="Digite o nome do objeto">
        <button type="submit">Pesquisar</button>
    </form>
    <p id="resultado"></p>
    <hr>
    
    <h2>Objetos cadastrados</h2>
    <table border="1">
        <tr>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Local</th>
            <th>Data</th>
            <th>Situação</th>
            <th>Ações</th>
        </tr>
        <tbody id="objetos"></tbody>
    </table>
</body>
</html>