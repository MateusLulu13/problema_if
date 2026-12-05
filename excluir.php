<?php

include "conexao.php";

$id = $_POST["id"];

$stmt = $conn->prepare(
    "DELETE FROM objetos WHERE id = :id"
);

$stmt->bindParam(":id", $id);

$stmt->execute();

echo "Objeto excluído!";

?>