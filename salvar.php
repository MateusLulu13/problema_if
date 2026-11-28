
<?php

include "dados.php";

$id = $_POST['id'] ?? '';
$aluno = $_POST['aluno'] ?? '';
$professor = $_POST['professor'] ?? '';
$data = $_POST['data'] ?? '';
$horario = $_POST['horario'] ?? '';

if (
    !is_string($id) ||
    !is_string($aluno) ||
    !is_string($professor) ||
    !is_string($data) ||
    !is_string($horario)
) {
    http_response_code(400);
    exit("Dados inválidos.");
}

$aluno = trim($aluno);
$professor = trim($professor);
$data = trim($data);
$horario = trim($horario);

if (
    $aluno == '' ||
    $professor == '' ||
    $data == '' ||
    $horario == ''
) {
    http_response_code(400);
    exit("Preencha todos os campos.");
}

// Verificar horário ocupado

foreach ($_SESSION['agendamentos'] as $agendamento) {

    if (
        $agendamento['professor'] == $professor &&
        $agendamento['data'] == $data &&
        $agendamento['horario'] == $horario &&
        $agendamento['id'] != $id
    ) {
        http_response_code(400);
        exit("Este horário já está ocupado.");
    }

}

// Dados do agendamento

$novoAgendamento = [
    'id' => $id,
    'aluno' => $aluno,
    'professor' => $professor,
    'data' => $data,
    'horario' => $horario
];

// Alteração

if ($id != '') {

    $encontrado = false;

    foreach ($_SESSION['agendamentos'] as $indice => $agendamento) {

        if ($agendamento['id'] == $id) {

            $_SESSION['agendamentos'][$indice] = $novoAgendamento;
            $encontrado = true;
            break;

        }

    }

    if (!$encontrado) {
        http_response_code(400);
        exit("Agendamento não encontrado.");
    }

    echo "Agendamento alterado com sucesso!";

} else {

    // Cadastro

    $novoAgendamento['id'] = uniqid();

    $_SESSION['agendamentos'][] = $novoAgendamento;

    echo "Agendamento cadastrado com sucesso!";

}

?>

