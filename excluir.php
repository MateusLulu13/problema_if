
<?php

include "dados.php";

$id = $_POST['id'] ?? '';

if (!is_string($id) || $id == '') {
    http_response_code(400);
    exit("ID inválido.");
}

foreach ($_SESSION['agendamentos'] as $indice => $agendamento) {

    if ($agendamento['id'] == $id) {

        unset($_SESSION['agendamentos'][$indice]);

        echo "Agendamento cancelado com sucesso!";
        exit;

    }

}

http_response_code(400);
echo "Agendamento não encontrado.";

?>
