
<?php

include "dados.php";

$professor = $_GET['professor'] ?? '';
$data = $_GET['data'] ?? '';

if (!is_string($professor) || !is_string($data)) {
    http_response_code(400);
    exit("Dados inválidos.");
}

foreach ($_SESSION['agendamentos'] as $agendamento) {

    if (
        ($professor == '' ||
         $agendamento['professor'] == $professor) &&
        ($data == '' ||
         $agendamento['data'] == $data)
    ) {

        echo '<tr>';

        echo '<td>' .
            htmlspecialchars($agendamento['aluno']) .
            '</td>';

        echo '<td>' .
            htmlspecialchars($agendamento['professor']) .
            '</td>';

        echo '<td>' .
            htmlspecialchars($agendamento['data']) .
            '</td>';

        echo '<td>' .
            htmlspecialchars($agendamento['horario']) .
            '</td>';

        echo '<td>';

        echo '<button type="button" class="editar"
            data-id="' . htmlspecialchars($agendamento['id']) . '"
            data-aluno="' . htmlspecialchars($agendamento['aluno']) . '"
            data-professor="' . htmlspecialchars($agendamento['professor']) . '"
            data-data="' . htmlspecialchars($agendamento['data']) . '"
            data-horario="' . htmlspecialchars($agendamento['horario']) . '">
            Reagendar
        </button>';

        echo '<button type="button" class="excluir"
            data-id="' . htmlspecialchars($agendamento['id']) . '">
            Cancelar
        </button>';

        echo '</td>';

        echo '</tr>';

    }

}

?>

