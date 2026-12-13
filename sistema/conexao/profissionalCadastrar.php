<?php
include_once "bd.php";
verificarSessao();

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

$sql = "INSERT INTO profissional (nome, registro_conselho, especialidade, telefone, paciente_id) 
        VALUES ('$nome', '$registro', '$especialidade', '$telefone', $pacienteSql)";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: ../profissional.php?sucesso=1");
    exit();
} else {
    echo "Erro ao cadastrar profissional: " . mysqli_error($conn);
}
?>
