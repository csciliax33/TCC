<?php
include_once "bd.php";
verificarSessao();

$id = intval($_POST["id"] ?? 0);
$nome = mysqli_real_escape_string($conn, trim($_POST["nome"] ?? ""));
$registro = mysqli_real_escape_string(
    $conn,
    trim($_POST["registro_conselho"] ?? ""),
);
$especialidade = mysqli_real_escape_string(
    $conn,
    trim($_POST["especialidade"] ?? ""),
);
$telefone = mysqli_real_escape_string($conn, trim($_POST["telefone"] ?? ""));
$paciente_id = intval($_POST["paciente_id"] ?? 0);
$pacienteSql = $paciente_id > 0 ? $paciente_id : "NULL";

if ($id > 0) {
    $sql = "UPDATE profissional 
            SET nome = '$nome', registro_conselho = '$registro', especialidade = '$especialidade', telefone = '$telefone', paciente_id = $pacienteSql 
            WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        header("Location: ../profissional.php?editado=1");
        exit();
    } else {
        echo "Erro ao editar profissional: " . mysqli_error($conn);
    }
} else {
    header("Location: ../profissional.php");
}
?>
