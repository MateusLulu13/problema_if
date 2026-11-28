
<?php

session_start();

if (!isset($_SESSION['agendamentos'])) {
    $_SESSION['agendamentos'] = [];
}

?>
