<?php
include_once("bd.php");
verificarSessao();

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $sql = "DELETE FROM agendamento WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: ../agendamento.php?excluido=1");
        exit();
    } else {
        echo "Erro ao excluir agendamento: " . mysqli_error($conn);
    }
} else {
    header("Location: ../agendamento.php");
}
?>
