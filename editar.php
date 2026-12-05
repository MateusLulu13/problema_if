<?php

include "conexao.php";

$id = $_POST["id"];
$nome = trim($_POST["nome"]);
$descricao = trim($_POST["descricao"]);
$local = trim($_POST["local"]);
$data = trim($_POST["data_encontrado"]);
$situacao = $_POST["situacao"];

if ($nome == "" || $descricao == "" ||
    $local == "" || $data == "") {

    exit("Preencha todos os campos.");

}

$stmt = $conn->prepare(
    "UPDATE objetos SET
    nome = :nome,
    descricao = :descricao,
    local = :local,
    data_encontrado = :data,
    situacao = :situacao
    WHERE id = :id"
);

$stmt->bindParam(":nome", $nome);
$stmt->bindParam(":descricao", $descricao);
$stmt->bindParam(":local", $local);
$stmt->bindParam(":data", $data);
$stmt->bindParam(":situacao", $situacao);
$stmt->bindParam(":id", $id);

$stmt->execute();

echo "Objeto alterado!";

?>