<?php

include "conexao.php";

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
    "INSERT INTO objetos
    (nome, descricao, local, data_encontrado, situacao)
    VALUES (:nome, :descricao, :local, :data, :situacao)"
);

$stmt->bindParam(":nome", $nome);
$stmt->bindParam(":descricao", $descricao);
$stmt->bindParam(":local", $local);
$stmt->bindParam(":data", $data);
$stmt->bindParam(":situacao", $situacao);

$stmt->execute();

echo "Objeto cadastrado!";

?>