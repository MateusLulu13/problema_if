<?php

include "conexao.php";

$nome = trim($_POST["nome"]);

if ($nome == "") {

    exit("Digite o nome de um objeto.");

}

$stmt = $conn->prepare(
    "SELECT * FROM objetos WHERE nome LIKE :nome"
);

$nome = "%" . $nome . "%";

$stmt->bindParam(":nome", $nome);

$stmt->execute();

$objetos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($objetos) == 0) {

    echo "Nenhum objeto encontrado.";

} else {

    foreach ($objetos as $linha) {

        echo "Nome: " . $linha["nome"] . "\n";
        echo "Descrição: " . $linha["descricao"] . "\n";
        echo "Local: " . $linha["local"] . "\n";
        echo "Data: " . $linha["data_encontrado"] . "\n";
        echo "Situação: " . $linha["situacao"] . "\n";
        echo "-------------------------\n";

    }

}

?>