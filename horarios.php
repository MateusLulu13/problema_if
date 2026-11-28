
<?php

include "dados.php";

$professor = $_GET['professor'] ?? '';
$data = $_GET['data'] ?? '';
$id = $_GET['id'] ?? '';

if (
    !is_string($professor) ||
    !is_string($data) ||
    !is_string($id)
) {
    http_response_code(400);
    exit("Dados inválidos.");
}

$horarios = [
    "08:00",
    "09:00",
    "10:00",
    "13:00",
    "14:00",
    "15:00"
];

echo '<option value="">Selecione um horário</option>';

foreach ($horarios as $horario) {

    $ocupado = false;

    foreach ($_SESSION['agendamentos'] as $agendamento) {

        if (
            $agendamento['professor'] == $professor &&
            $agendamento['data'] == $data &&
            $agendamento['horario'] == $horario &&
            $agendamento['id'] != $id
        ) {
            $ocupado = true;
        }

    }

    if (!$ocupado) {
        echo '<option value="' . $horario . '">' .
             $horario . '</option>';
    }

}

?>

