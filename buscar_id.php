<?php

include "conexao.php";

$id = $_POST["id"];

$stmt = $conn->prepare(
    "SELECT * FROM objetos WHERE id = :id"
);

$stmt->bindParam(":id", $id);

$stmt->execute();

$objeto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($objeto) {

    echo $objeto["id"] . "|";
    echo $objeto["nome"] . "|";
    echo $objeto["descricao"] . "|";
    echo $objeto["local"] . "|";
    echo $objeto["data_encontrado"] . "|";
    echo $objeto["situacao"];

}

?>