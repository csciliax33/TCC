<?php
include_once("bd.php");
verificarSessao();

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $sql = "DELETE FROM paciente WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: ../paciente.php?excluido=1");
        exit();
    } else {
        echo "Erro ao excluir paciente: " . mysqli_error($conn);
    }
} else {
    header("Location: ../paciente.php");
}
?>
