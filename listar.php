<?php

include "conexao.php";

$stmt = $conn->prepare("SELECT * FROM objetos");

$stmt->execute();

$objetos = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($objetos as $linha) {

    echo $linha["id"] . "|";
    echo $linha["nome"] . "|";
    echo $linha["descricao"] . "|";
    echo $linha["local"] . "|";
    echo $linha["data_encontrado"] . "|";
    echo $linha["situacao"] . "\n";

}

?>